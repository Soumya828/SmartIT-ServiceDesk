<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(5, min($perPage, 100));

        $tickets = Ticket::with(['status', 'priority', 'category', 'assignedUser'])
            ->where(function ($query) use ($user) {
                $query->where('requester_id', $user->id)
                    ->orWhere('assigned_to', $user->id);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($tickets);
    }

    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        $user = $request->user();

        abort_unless($ticket->requester_id === $user->id || $ticket->assigned_to === $user->id, 403);

        $ticket->load(['status', 'priority', 'category', 'assignedUser', 'requester']);

        return response()->json(['data' => $ticket]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:255'],
            'priority' => ['nullable', 'string', 'max:255'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $categoryId = $data['category'] ? TicketCategory::firstWhere('name', $data['category'])->id ?? null : null;
        $priorityId = $data['priority'] ? TicketPriority::firstWhere('name', $data['priority'])->id ?? null : null;
        $statusId = TicketStatus::where('name', 'Open')->value('id') ?? TicketStatus::query()->value('id');

        $ticket = Ticket::create([
            'ticket_number' => 'TCKT-' . now()->format('YmdHis') . '-' . rand(100, 999),
            'subject' => $data['subject'],
            'description' => $data['description'] ?? null,
            'requester_id' => $request->user()->id,
            'assigned_to' => $data['assigned_to'] ?? null,
            'category_id' => $categoryId,
            'priority_id' => $priorityId,
            'status_id' => $statusId,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json(['data' => $ticket->load(['status', 'priority', 'category', 'assignedUser'])], 201);
    }

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        $user = $request->user();

        abort_unless($ticket->requester_id === $user->id || $ticket->assigned_to === $user->id, 403);

        $data = $request->validate([
            'subject' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'status' => ['sometimes', 'string', 'max:255'],
            'priority' => ['sometimes', 'string', 'max:255'],
            'assigned_to' => ['sometimes', 'nullable', 'exists:users,id'],
        ]);

        if (! empty($data['status'])) {
            $ticket->status_id = TicketStatus::firstWhere('name', $data['status'])->id ?? $ticket->status_id;
        }

        if (! empty($data['priority'])) {
            $ticket->priority_id = TicketPriority::firstWhere('name', $data['priority'])->id ?? $ticket->priority_id;
        }

        $ticket->fill([
            'subject' => $data['subject'] ?? $ticket->subject,
            'description' => $data['description'] ?? $ticket->description,
            'assigned_to' => array_key_exists('assigned_to', $data) ? $data['assigned_to'] : $ticket->assigned_to,
            'updated_by' => $user->id,
        ])->save();

        return response()->json(['data' => $ticket->load(['status', 'priority', 'category', 'assignedUser'])]);
    }
}
