<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PDO;
use Throwable;

class DatabaseSetupController extends Controller
{
    /**
     * One-hit database & table bootstrap endpoint for live deployment.
     * Route: GET /setup-database/{token?}
     */
    public function run(Request $request, ?string $token = null)
    {
        if (! config('nexteck.db_setup_enabled')) {
            abort(403, 'Database setup route is disabled. Set DB_SETUP_ENABLED=true in .env to run setup.');
        }

        $providedToken = $token ?: $request->query('token');
        $expectedToken = (string) config('nexteck.db_setup_token');

        if ($expectedToken === '' || ! hash_equals($expectedToken, (string) $providedToken)) {
            return response()->view('setup.database', [
                'authorized' => false,
                'steps' => [],
                'migrationOutput' => null,
                'error' => 'Invalid or missing setup token. Append your DB_SETUP_TOKEN to the URL (e.g. /setup-database/your-token).',
                'adminEmail' => config('nexteck.admin_email'),
            ], 403);
        }

        $steps = [];
        $error = null;
        $migrationOutput = null;

        try {
            $connection = config('database.default');
            $dbConfig = config("database.connections.{$connection}", []);

            // Step 1: Ensure database exists (MySQL / SQLite)
            if ($connection === 'mysql') {
                $dbName = $dbConfig['database'] ?? '';
                $host = $dbConfig['host'] ?? '127.0.0.1';
                $port = $dbConfig['port'] ?? '3306';
                $username = $dbConfig['username'] ?? 'root';
                $password = $dbConfig['password'] ?? '';
                $charset = $dbConfig['charset'] ?? 'utf8mb4';
                $collation = $dbConfig['collation'] ?? 'utf8mb4_unicode_ci';

                if (! preg_match('/^[A-Za-z0-9_]+$/', $dbName)) {
                    throw new \RuntimeException('Invalid database name format in DB_DATABASE.');
                }

                try {
                    $dsn = "mysql:host={$host};port={$port};charset={$charset}";
                    $pdo = new PDO($dsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    ]);
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$collation}");
                    $steps[] = [
                        'label' => 'MySQL Database Check / Create',
                        'status' => 'ok',
                        'detail' => "Database `{$dbName}` is ready.",
                    ];
                } catch (Throwable $createEx) {
                    // On shared hosting / Plesk, CREATE DATABASE privilege is often restricted even though the DB already exists
                    DB::purge($connection);
                    DB::connection($connection)->getPdo();
                    $steps[] = [
                        'label' => 'MySQL Database Connection',
                        'status' => 'ok',
                        'detail' => "Connected directly to pre-created database `{$dbName}` (CREATE DATABASE skipped: {$createEx->getMessage()}).",
                    ];
                }
            } elseif ($connection === 'sqlite') {
                $sqlitePath = $dbConfig['database'] ?? '';
                if ($sqlitePath && $sqlitePath !== ':memory:' && ! file_exists($sqlitePath)) {
                    $dir = dirname($sqlitePath);
                    if (! is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    touch($sqlitePath);
                }
                $steps[] = [
                    'label' => 'SQLite Database File',
                    'status' => 'ok',
                    'detail' => "SQLite storage ready at {$sqlitePath}.",
                ];
            }

            // Reconnect and run migrations safely (never destructive)
            DB::purge($connection);
            DB::reconnect($connection);

            Artisan::call('migrate', ['--force' => true]);
            $migrationOutput = trim(Artisan::output());

            $steps[] = [
                'label' => 'Schema Migrations',
                'status' => 'ok',
                'detail' => $migrationOutput ?: 'All migrations applied successfully.',
            ];

            // Verify required tables
            $requiredTables = ['users', 'contacts', 'technology_audit_requests'];
            $missing = array_filter($requiredTables, fn ($t) => ! Schema::hasTable($t));
            if (! empty($missing)) {
                throw new \RuntimeException('Missing expected tables after migration: ' . implode(', ', $missing));
            }

            $steps[] = [
                'label' => 'Required Tables Verified',
                'status' => 'ok',
                'detail' => 'Tables verified: ' . implode(', ', $requiredTables),
            ];

            // Ensure Admin User exists without overwriting existing admin records
            $adminEmail = config('nexteck.admin_email');
            $admin = User::where('email', $adminEmail)->first();

            if (! $admin) {
                $admin = User::create([
                    'name' => config('nexteck.admin_name'),
                    'email' => $adminEmail,
                    'password' => Hash::make((string) config('nexteck.admin_password')),
                    'is_admin' => true,
                    'email_verified_at' => now(),
                ]);
                $steps[] = [
                    'label' => 'Admin Account Created',
                    'status' => 'ok',
                    'detail' => "Admin account ready for {$admin->email}.",
                ];
            } else {
                if (! $admin->is_admin) {
                    $admin->update(['is_admin' => true]);
                }
                $steps[] = [
                    'label' => 'Admin Account Verified',
                    'status' => 'ok',
                    'detail' => "Existing admin account preserved for {$admin->email}.",
                ];
            }
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $steps[] = [
                'label' => 'Setup Failed',
                'status' => 'error',
                'detail' => $error,
            ];
        }

        return response()->view('setup.database', [
            'authorized' => true,
            'steps' => $steps,
            'migrationOutput' => $migrationOutput,
            'error' => $error,
            'adminEmail' => config('nexteck.admin_email'),
        ], $error ? 500 : 200);
    }
}
