<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'ticketReplies', 'category']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->date) {
            if ($request->date === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($request->date === 'week') {
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($request->date === 'month') {
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
            }
        }

        // Pagination
        $perPage = $request->input('per_page', 15);
        $tickets = $query->orderBy('updated_at', 'desc')->paginate($perPage);

        return response()->json([
            'data' => $tickets->items(),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'category_id' => 'required|exists:categories,id',
        ]);

        $ticket = Ticket::create([
            'code' => strtoupper(Str::random(8)),
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'open',
            'priority' => $validated['priority'],
            'category_id' => $validated['category_id'],
        ]);

        return response()->json([
            'message' => 'Ticket created successfully',
            'data' => $ticket->load('category')
        ], 201);
    }

    public function show(Request $request, $code)
    {
        $ticket = Ticket::with(['user', 'ticketReplies.user'])->where('code', $code)->firstOrFail();

        if ($request->user()->role !== 'admin' && $ticket->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'data' => $ticket
        ]);
    }

    public function reply(Request $request, $code)
    {
        $ticket = Ticket::where('code', $code)->firstOrFail();

        if ($request->user()->role !== 'admin' && $ticket->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'status' => 'nullable|in:open,in_progress,resolved,rejected',
        ]);

        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        if (isset($validated['status']) && $request->user()->role === 'admin') {
            $ticket->update(['status' => $validated['status']]);
        }

        // Touch the ticket to update its updated_at timestamp
        $ticket->touch();

        return response()->json([
            'message' => 'Reply added successfully',
            'data' => $reply->load('user')
        ], 201);
    }

    public function updateStatus(Request $request, $code)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ticket = Ticket::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,rejected',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status updated successfully',
            'data' => $ticket
        ]);
    }

    public function updatePriority(Request $request, $code)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ticket = Ticket::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high',
        ]);

        $ticket->update(['priority' => $validated['priority']]);

        return response()->json([
            'message' => 'Priority updated successfully',
            'data' => $ticket
        ]);
    }

    public function assign(Request $request, $code)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ticket = Ticket::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'admin_id' => 'required|exists:users,id',
        ]);

        // Verify the user is an admin
        $admin = \App\Models\User::findOrFail($validated['admin_id']);
        if ($admin->role !== 'admin') {
            return response()->json(['message' => 'User is not an admin'], 400);
        }

        $ticket->update(['assigned_to' => $validated['admin_id']]);

        return response()->json([
            'message' => 'Ticket assigned successfully',
            'data' => $ticket->load('assignedTo')
        ]);
    }

    public function destroy(Request $request, $code)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ticket = Ticket::where('code', $code)->firstOrFail();

        // Delete all ticket replies first
        $ticket->ticketReplies()->delete();

        // Delete the ticket
        $ticket->delete();

        return response()->json([
            'message' => 'Ticket deleted successfully'
        ]);
    }
}
