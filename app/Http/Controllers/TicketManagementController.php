<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use App\Models\SlaPolicy;
use App\Services\SlaService;
use App\Services\NotificationService;
use App\Services\TicketAssistantService;
use Illuminate\Http\Request;

class TicketManagementController extends Controller
{
    public function index()
    {
        $query = Ticket::with(['requester', 'assignedUser', 'status', 'priority', 'category', 'asset']);

        if (auth()->user()->hasPermissionTo('tickets.view-own') && ! auth()->user()->hasPermissionTo('tickets.view')) {
            $query->where(function ($ownQuery) {
                $ownQuery->where('requester_id', auth()->id())
                    ->orWhere('assigned_to', auth()->id());
            });
        }

        $search = request('search');

        if ($search) {
            $query->where(function ($ticketQuery) use ($search) {
                $ticketQuery->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('requester', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('assignedUser', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        foreach (['status_id', 'priority_id', 'category_id', 'assigned_to', 'source', 'impact', 'urgency'] as $filter) {
            if (request()->filled($filter)) {
                $query->where($filter, request($filter));
            }
        }

        return view('tickets.index', [
            'tickets' => $query->latest()->paginate(12)->withQueryString(),
            'statuses' => TicketStatus::orderBy('id')->get(),
            'priorities' => TicketPriority::orderBy('level')->get(),
            'categories' => TicketCategory::where('is_active', true)->orderBy('name')->get(),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create()
    {
        return view('tickets.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['ticket_number'] = $this->nextTicketNumber();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();
        $ticket = Ticket::create($data);
        app(SlaService::class)->applyDeadlines($ticket);
        app(NotificationService::class)->sendToTicketStakeholders($ticket, 'ticket_created', 'New ticket: ' . $ticket->ticket_number, $ticket->subject);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket, TicketAssistantService $assistant)
    {
        $this->authorize('view', $ticket);

        $ticket->load(['requester', 'assignedUser', 'asset', 'category', 'priority', 'status', 'comments.user', 'slaLogs', 'attachments']);
        $analysis = $assistant->analyze($ticket);

        return view('tickets.show', [
            'ticket' => $ticket,
            'statuses' => TicketStatus::orderBy('id')->get(),
            'analysis' => $analysis,
        ]);
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        return view('tickets.edit', array_merge(['ticket' => $ticket], $this->formOptions()));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $assignedBefore = $ticket->assigned_to;
        $ticket->update(array_merge($this->validatedData($request, $ticket), ['updated_by' => auth()->id()]));
        app(SlaService::class)->applyDeadlines($ticket);

        if ($ticket->assigned_to && $ticket->assigned_to !== $assignedBefore) {
            app(NotificationService::class)->sendToUser($ticket->assignedUser, 'ticket_assigned', 'Ticket assigned: ' . $ticket->ticket_number, $ticket->subject, route('tickets.show', $ticket));
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $this->authorize('resolve', $ticket);

        $data = $request->validate(['status_id' => ['required', 'exists:ticket_statuses,id']]);
        $status = TicketStatus::findOrFail($data['status_id']);
        $updates = ['status_id' => $status->id, 'updated_by' => auth()->id()];

        if ($status->name === 'Resolved' && ! $ticket->resolved_at) {
            $updates['resolved_at'] = now();
        }
        if ($status->name === 'Closed' && ! $ticket->closed_at) {
            $updates['closed_at'] = now();
        }

        $ticket->update($updates);

        if ($status->name === 'Resolved') {
            app(NotificationService::class)->sendToTicketStakeholders($ticket, 'ticket_resolved', 'Ticket resolved: ' . $ticket->ticket_number, $ticket->subject);
        }

        return back()->with('success', 'Ticket status updated.');
    }

    public function storeComment(Request $request, Ticket $ticket)
    {
        $this->authorize('comment', $ticket);

        $data = $request->validate(['body' => ['required', 'string', 'max:10000']]);
        $ticket->comments()->create(['user_id' => auth()->id() ?? User::query()->value('id'), 'body' => $data['body'], 'is_internal' => true]);

        return back()->with('success', 'Comment added.');
    }

    public function updateResolution(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['resolution_note' => ['required', 'string', 'max:10000']]);
        $ticket->update(['resolution_note' => $data['resolution_note'], 'updated_by' => auth()->id()]);

        return back()->with('success', 'Resolution notes saved.');
    }

    public function manageOptions()
    {
        return view('tickets.options', [
            'statuses' => TicketStatus::orderBy('id')->get(),
            'priorities' => TicketPriority::orderBy('level')->get(),
            'categories' => TicketCategory::orderBy('name')->get(),
            'slaPolicies' => SlaPolicy::with('priority')->orderBy('priority_id')->get(),
        ]);
    }

    public function slaReport()
    {
        $breached = Ticket::with(['priority', 'status', 'assignedUser'])->whereNotNull('sla_breached_at')->latest('sla_breached_at')->paginate(20);
        $counts = ['breached' => Ticket::whereNotNull('sla_breached_at')->count(), 'open' => Ticket::whereHas('status', fn ($query) => $query->where('is_closed', false))->count(), 'at_risk' => Ticket::whereHas('status', fn ($query) => $query->where('is_closed', false))->whereNotNull('resolution_due_at')->whereBetween('resolution_due_at', [now(), now()->addHours(4)])->count()];

        return view('tickets.sla-report', compact('breached', 'counts'));
    }

    public function updateSlaPolicy(Request $request, SlaPolicy $slaPolicy)
    {
        $data = $request->validate(['response_time_minutes' => ['required', 'integer', 'min:1'], 'resolution_time_minutes' => ['required', 'integer', 'min:1'], 'is_active' => ['nullable', 'boolean']]);
        $slaPolicy->update($data);

        return back()->with('success', 'SLA policy updated.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:ticket_categories,name']]);
        TicketCategory::create(['name' => $data['name'], 'is_active' => true]);

        return back()->with('success', 'Ticket category added.');
    }

    public function storePriority(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:ticket_priorities,name'],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'response_time_minutes' => ['nullable', 'integer', 'min:1'],
            'resolution_time_minutes' => ['nullable', 'integer', 'min:1'],
        ]);
        TicketPriority::create($data);

        return back()->with('success', 'Ticket priority added.');
    }

    private function formOptions(): array
    {
        return [
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'assets' => Asset::orderBy('asset_tag')->get(['id', 'asset_tag', 'hostname']),
            'statuses' => TicketStatus::orderBy('id')->get(),
            'priorities' => TicketPriority::orderBy('level')->get(),
            'categories' => TicketCategory::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function validatedData(Request $request, ?Ticket $ticket = null): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requester_id' => ['required', 'exists:users,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'category_id' => ['required', 'exists:ticket_categories,id'],
            'priority_id' => ['required', 'exists:ticket_priorities,id'],
            'status_id' => ['required', 'exists:ticket_statuses,id'],
            'source' => ['required', 'in:portal,email,phone,agent,monitoring'],
            'impact' => ['required', 'in:low,medium,high'],
            'urgency' => ['required', 'in:low,medium,high'],
            'due_at' => ['nullable', 'date'],
            'resolution_note' => ['nullable', 'string'],
        ]);
    }

    private function nextTicketNumber(): string
    {
        $nextId = (Ticket::withTrashed()->max('id') ?? 0) + 1;

        return 'INC-' . now()->format('Y') . '-' . str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }
}
