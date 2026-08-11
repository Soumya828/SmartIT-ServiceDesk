<?php

namespace App\Http\Controllers;

use App\Models\ServiceCatalogApproval;
use App\Models\ServiceCatalogRequest;
use App\Models\TicketPriority;
use App\Models\SlaPolicy;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ServiceCatalogController extends Controller
{
    public function index()
    {
        $query = ServiceCatalogRequest::with(['requester', 'assignedTo', 'priority']);

        if (auth()->user()->hasPermissionTo('servicecatalog.view-own') && ! auth()->user()->hasPermissionTo('servicecatalog.view')) {
            $query->where('requester_id', auth()->id());
        }

        if ($serviceType = request('service_type')) {
            $query->where('service_type', $serviceType);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($approvalStatus = request('approval_status')) {
            $query->where('approval_status', $approvalStatus);
        }
        if ($fulfillmentStatus = request('fulfillment_status')) {
            $query->where('fulfillment_status', $fulfillmentStatus);
        }

        return view('service_catalog.index', [
            'requests' => $query->latest()->paginate(12)->withQueryString(),
            'serviceTypes' => ServiceCatalogRequest::serviceTypes(),
            'statuses' => ['Pending Approval', 'Approved', 'Rejected', 'In Progress', 'Fulfilled', 'Cancelled'],
            'approvalStatuses' => ['Pending', 'Approved', 'Rejected'],
            'fulfillmentStatuses' => ['Pending', 'In Progress', 'Fulfilled'],
        ]);
    }

    public function create()
    {
        return view('service_catalog.create', [
            'serviceTypes' => ServiceCatalogRequest::serviceTypes(),
            'priorities' => TicketPriority::orderBy('level')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_type' => ['required', 'in:' . implode(',', ServiceCatalogRequest::serviceTypes())],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority_id' => ['nullable', 'exists:ticket_priorities,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $data['requester_id'] = auth()->id();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();
        $data['request_number'] = $this->nextRequestNumber();

        $requestRecord = ServiceCatalogRequest::create($data);

        $this->applyServiceSla($requestRecord);
        app(NotificationService::class)->sendToUser(auth()->user(), 'service_request_created', 'Service request created: ' . $requestRecord->request_number, $requestRecord->subject);

        return redirect()->route('service-catalog.show', $requestRecord)->with('success', 'Service request submitted.');
    }

    public function show(ServiceCatalogRequest $serviceCatalogRequest)
    {
        $serviceCatalogRequest->load(['requester', 'assignedTo', 'priority', 'approvals', 'fulfilledBy']);

        return view('service_catalog.show', [
            'request' => $serviceCatalogRequest,
            'allStatuses' => ['Pending Approval', 'Approved', 'Rejected', 'In Progress', 'Fulfilled', 'Cancelled'],
            'approvalStatuses' => ['Pending', 'Approved', 'Rejected'],
            'fulfillmentStatuses' => ['Pending', 'In Progress', 'Fulfilled'],
        ]);
    }

    public function approve(Request $request, ServiceCatalogRequest $serviceCatalogRequest)
    {
        $data = $request->validate(['approval_status' => ['required', 'in:Approved,Rejected'], 'approval_notes' => ['nullable', 'string']]);
        $serviceCatalogRequest->update([
            'approval_status' => $data['approval_status'],
            'status' => $data['approval_status'] === 'Approved' ? 'Approved' : 'Rejected',
            'approval_notes' => $data['approval_notes'],
            'approved_at' => now(),
            'updated_by' => auth()->id(),
        ]);

        ServiceCatalogApproval::create([
            'request_id' => $serviceCatalogRequest->id,
            'approver_id' => auth()->id(),
            'status' => $data['approval_status'],
            'notes' => $data['approval_notes'],
            'approved_at' => now(),
        ]);

        app(NotificationService::class)->sendToUser($serviceCatalogRequest->requester, 'service_request_approval', 'Service request ' . strtolower($data['approval_status']) . ': ' . $serviceCatalogRequest->request_number, $serviceCatalogRequest->subject);

        return back()->with('success', 'Service request ' . strtolower($data['approval_status']) . '.');
    }

    public function fulfill(Request $request, ServiceCatalogRequest $serviceCatalogRequest)
    {
        $data = $request->validate(['fulfillment_status' => ['required', 'in:In Progress,Fulfilled'], 'approved_at' => ['nullable', 'date'], 'approval_notes' => ['nullable', 'string']]);

        $serviceCatalogRequest->update([
            'fulfillment_status' => $data['fulfillment_status'],
            'status' => $data['fulfillment_status'] === 'Fulfilled' ? 'Fulfilled' : $serviceCatalogRequest->status,
            'fulfilled_at' => $data['fulfillment_status'] === 'Fulfilled' ? now() : null,
            'fulfilled_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        app(NotificationService::class)->sendToUser($serviceCatalogRequest->requester, 'service_request_fulfilled', 'Service request update: ' . $serviceCatalogRequest->request_number, $serviceCatalogRequest->subject);

        return back()->with('success', 'Fulfillment status updated.');
    }

    private function applyServiceSla(ServiceCatalogRequest $requestRecord): void
    {
        if (! $requestRecord->priority_id) {
            return;
        }

        $policy = SlaPolicy::where('priority_id', $requestRecord->priority_id)->where('is_active', true)->first();
        if (! $policy) {
            return;
        }

        $base = $requestRecord->created_at ?: now();
        $requestRecord->update([
            'response_due_at' => $requestRecord->response_due_at ?: $base->copy()->addMinutes($policy->response_time_minutes),
            'resolution_due_at' => $requestRecord->resolution_due_at ?: $base->copy()->addMinutes($policy->resolution_time_minutes),
        ]);
    }

    private function nextRequestNumber(): string
    {
        $nextId = (ServiceCatalogRequest::withTrashed()->max('id') ?? 0) + 1;

        return 'SVC-' . now()->format('Y') . '-' . str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }
}
