<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function statistics(Request $request)
    {
        $query = Ticket::query();
        
        // Filter by user if not admin
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $totalTickets = $query->count();
        $activeTickets = (clone $query)->whereIn('status', ['open', 'in_progress'])->count();
        $resolvedTickets = (clone $query)->where('status', 'resolved')->count();
        $rejectedTickets = (clone $query)->where('status', 'rejected')->count();
        $openTickets = (clone $query)->where('status', 'open')->count();
        $inProgressTickets = (clone $query)->where('status', 'in_progress')->count();

        // FIX Bug #3: Calculate average resolution time using SQL aggregation
        // instead of loading all resolved tickets into PHP memory (prevents OOM)
        $avgResolutionTime = (clone $query)
            ->where('status', 'resolved')
            ->selectRaw('ROUND(AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)), 1) as avg_hours')
            ->value('avg_hours') ?? 0;

        return response()->json([
            'data' => [
                'total_tickets' => $totalTickets,
                'active_tickets' => $activeTickets,
                'resolved_tickets' => $resolvedTickets,
                'rejected_tickets' => $rejectedTickets,
                'open_tickets' => $openTickets,
                'in_progress_tickets' => $inProgressTickets,
                'avg_resolution_time' => $avgResolutionTime,
            ]
        ]);
    }
}
