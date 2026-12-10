<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TechnologyAuditRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditRequestManagementController extends Controller
{
    public function index(Request $request): View
    {
        $audits = TechnologyAuditRequest::query()
            ->search($request->string('search')->toString())
            ->filterIndustry($request->string('industry')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.audits.index', [
            'audits' => $audits,
            'industries' => config('nexteck.industries'),
            'statuses' => config('nexteck.statuses'),
        ]);
    }

    public function show(TechnologyAuditRequest $auditRequest): View
    {
        return view('admin.audits.show', [
            'auditRequest' => $auditRequest,
            'statuses' => config('nexteck.statuses'),
        ]);
    }

    public function update(Request $request, TechnologyAuditRequest $auditRequest): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(config('nexteck.statuses'))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $auditRequest->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $auditRequest->id,
                'status' => $auditRequest->status,
            ]);
        }

        return redirect()
            ->route('admin.audits.show', $auditRequest)
            ->with('status', 'Audit request status and internal notes updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = TechnologyAuditRequest::query()
            ->search($request->string('search')->toString())
            ->filterIndustry($request->string('industry')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->get();

        $filename = 'nexteck-audit-requests-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Company', 'Website', 'Industry', 'Company Size', 'Status', 'Main Challenge', 'Additional Message', 'Internal Notes', 'Created At']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->name,
                    $row->email,
                    $row->company_name,
                    $row->website,
                    $row->industry,
                    $row->company_size,
                    $row->status,
                    $row->main_challenge,
                    $row->additional_message,
                    $row->admin_notes,
                    $row->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
