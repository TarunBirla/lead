<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactManagementController extends Controller
{
    public function index(Request $request): View
    {
        $contacts = Contact::query()
            ->search($request->string('search')->toString())
            ->filterService($request->string('service')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', [
            'contacts' => $contacts,
            'services' => config('nexteck.services'),
            'statuses' => config('nexteck.statuses'),
        ]);
    }

    public function show(Contact $contact): View
    {
        return view('admin.contacts.show', [
            'contact' => $contact,
            'statuses' => config('nexteck.statuses'),
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(config('nexteck.statuses'))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $contact->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $contact->id,
                'status' => $contact->status,
            ]);
        }

        return redirect()
            ->route('admin.contacts.show', $contact)
            ->with('status', 'Enquiry status and internal notes updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = Contact::query()
            ->search($request->string('search')->toString())
            ->filterService($request->string('service')->toString())
            ->filterStatus($request->string('status')->toString())
            ->latest()
            ->get();

        $filename = 'nexteck-contacts-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Company', 'Phone', 'Website', 'Service', 'Status', 'Message', 'Internal Notes', 'Created At']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->name,
                    $row->email,
                    $row->company_name,
                    $row->phone,
                    $row->website,
                    $row->service,
                    $row->status,
                    $row->message,
                    $row->admin_notes,
                    $row->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
