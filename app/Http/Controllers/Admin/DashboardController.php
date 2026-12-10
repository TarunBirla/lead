<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\TechnologyAuditRequest;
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

        $metrics = [
            'total_enquiries' => $contactCount + $auditCount,
            'new_enquiries' => $newContacts + $newAudits,
            'audit_requests' => $auditCount,
            'pending_follow_ups' => $pendingContacts + $pendingAudits,
            'contact_count' => $contactCount,
        ];

        $recentContacts = Contact::latest()->take(5)->get();
        $recentAudits = TechnologyAuditRequest::latest()->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'recentContacts', 'recentAudits'));
    }
}
