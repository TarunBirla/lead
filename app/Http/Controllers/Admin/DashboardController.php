<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\TechnologyAuditRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $contactCount = Contact::count();
        $auditCount = TechnologyAuditRequest::count();
        $newContacts = Contact::where('status', 'New')->count();
        $newAudits = TechnologyAuditRequest::where('status', 'New')->count();
        $pendingContacts = Contact::whereIn('status', ['New', 'Contacted', 'In Progress'])->count();
        $pendingAudits = TechnologyAuditRequest::whereIn('status', ['New', 'Contacted', 'In Progress'])->count();
        $convertedCount = Contact::where('status', 'Converted')->count()
            + TechnologyAuditRequest::where('status', 'Converted')->count();

        $totalEnquiries = $contactCount + $auditCount;

        $metrics = [
            'total_enquiries' => $totalEnquiries,
            'new_enquiries' => $newContacts + $newAudits,
            'audit_requests' => $auditCount,
            'contact_count' => $contactCount,
            'pending_follow_ups' => $pendingContacts + $pendingAudits,
            'converted_count' => $convertedCount,
        ];

        $statuses = config('nexteck.statuses');
        $contactStatusCounts = Contact::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        $auditStatusCounts = TechnologyAuditRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $pipeline = [];
        foreach ($statuses as $status) {
            $c = (int) ($contactStatusCounts[$status] ?? 0);
            $a = (int) ($auditStatusCounts[$status] ?? 0);
            $sum = $c + $a;
            $pipeline[] = [
                'status' => $status,
                'contacts' => $c,
                'audits' => $a,
                'total' => $sum,
                'percent' => $totalEnquiries > 0 ? (int) round(($sum / $totalEnquiries) * 100) : 0,
            ];
        }

        $topServices = Contact::select('service', DB::raw('count(*) as total'))
            ->groupBy('service')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $topIndustries = TechnologyAuditRequest::select('industry', DB::raw('count(*) as total'))
            ->groupBy('industry')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $recentContacts = Contact::latest()->take(6)->get();
        $recentAudits = TechnologyAuditRequest::latest()->take(6)->get();

        $approvalQueue = collect()
            ->merge($recentContacts->map(function (Contact $contact) {
                return [
                    'id' => $contact->id,
                    'type' => 'contact',
                    'track_label' => 'CONTACT ENQUIRY · ' . strtoupper($contact->service),
                    'title' => $contact->name . ' — ' . $contact->company_name,
                    'summary' => $contact->message,
                    'meta_right' => $contact->email . ' · ' . ($contact->created_at?->diffForHumans() ?? 'Just now'),
                    'status' => $contact->status,
                    'show_url' => route('admin.contacts.show', $contact),
                    'update_url' => route('admin.contacts.update', $contact),
                    'sort_at' => $contact->created_at?->timestamp ?? 0,
                ];
            }))
            ->merge($recentAudits->map(function (TechnologyAuditRequest $audit) {
                return [
                    'id' => $audit->id,
                    'type' => 'audit',
                    'track_label' => 'AUDIT REQUEST · ' . strtoupper($audit->industry),
                    'title' => $audit->company_name . ' (' . $audit->company_size . ')',
                    'summary' => $audit->main_challenge,
                    'meta_right' => $audit->name . ' · ' . ($audit->created_at?->diffForHumans() ?? 'Just now'),
                    'status' => $audit->status,
                    'show_url' => route('admin.audits.show', $audit),
                    'update_url' => route('admin.audits.update', $audit),
                    'sort_at' => $audit->created_at?->timestamp ?? 0,
                ];
            }))
            ->sortByDesc('sort_at')
            ->values();

        return view('admin.dashboard', compact(
            'metrics',
            'pipeline',
            'topServices',
            'topIndustries',
            'recentContacts',
            'recentAudits',
            'approvalQueue'
        ));
    }
}
