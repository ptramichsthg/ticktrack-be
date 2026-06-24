<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'monthly'); // daily, weekly, monthly, yearly
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // Build base query
        $query = Ticket::query();

        // Apply date filters based on type
        switch ($type) {
            case 'daily':
                $query->whereDate('created_at', Carbon::create($year, $month, $request->get('day', now()->day)));
                break;
            case 'weekly':
                $startOfWeek = Carbon::create($year, $month)->startOfWeek();
                $endOfWeek = Carbon::create($year, $month)->endOfWeek();
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereYear('created_at', $year)
                      ->whereMonth('created_at', $month);
                break;
            case 'yearly':
                $query->whereYear('created_at', $year);
                break;
        }

        // Statistics
        $totalTickets = $query->count();
        $resolvedTickets = (clone $query)->where('status', 'resolved')->count();
        
        // Average resolution time (in hours)
        $avgResolutionTime = (clone $query)
            ->where('status', 'resolved')
            ->selectRaw('ROUND(AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)), 1) as avg_hours')
            ->value('avg_hours') ?? 0;

        // Satisfaction rate (placeholder - will be implemented when rating system is added)
        $satisfactionRate = 92;

        // Ticket trend data
        $trendData = $this->getTicketTrend($type, $year, $month);

        // Category distribution
        $categoryData = $this->getCategoryDistribution($query);

        return response()->json([
            'data' => [
                'statistics' => [
                    'total_tickets' => $totalTickets,
                    'resolved_tickets' => $resolvedTickets,
                    'avg_resolution_time' => $avgResolutionTime,
                    'satisfaction_rate' => $satisfactionRate,
                ],
                'trend' => $trendData,
                'categories' => $categoryData,
            ]
        ]);
    }

    private function getTicketTrend($type, $year, $month)
    {
        if ($type === 'yearly') {
            // Monthly data for the year
            $created = Ticket::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', $year)
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray();

            $resolved = Ticket::selectRaw('MONTH(updated_at) as month, COUNT(*) as count')
                ->whereYear('updated_at', $year)
                ->where('status', 'resolved')
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray();

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $createdData = [];
            $resolvedData = [];

            for ($i = 1; $i <= 12; $i++) {
                $createdData[] = $created[$i] ?? 0;
                $resolvedData[] = $resolved[$i] ?? 0;
            }

            return [
                'labels' => $labels,
                'created' => $createdData,
                'resolved' => $resolvedData,
            ];
        }

        if ($type === 'monthly') {
            // Daily data for the month
            $daysInMonth = Carbon::create($year, $month)->daysInMonth;
            
            $created = Ticket::selectRaw('DAY(created_at) as day, COUNT(*) as count')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->groupBy('day')
                ->pluck('count', 'day')
                ->toArray();

            $resolved = Ticket::selectRaw('DAY(updated_at) as day, COUNT(*) as count')
                ->whereYear('updated_at', $year)
                ->whereMonth('updated_at', $month)
                ->where('status', 'resolved')
                ->groupBy('day')
                ->pluck('count', 'day')
                ->toArray();

            $labels = [];
            $createdData = [];
            $resolvedData = [];

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $labels[] = $i;
                $createdData[] = $created[$i] ?? 0;
                $resolvedData[] = $resolved[$i] ?? 0;
            }

            return [
                'labels' => $labels,
                'created' => $createdData,
                'resolved' => $resolvedData,
            ];
        }

        // Default: return empty data
        return [
            'labels' => [],
            'created' => [],
            'resolved' => [],
        ];
    }

    private function getCategoryDistribution($query)
    {
        $categories = Category::withCount(['tickets' => function ($q) use ($query) {
            $q->whereIn('id', $query->pluck('id'));
        }])
        ->having('tickets_count', '>', 0)
        ->get();

        return [
            'labels' => $categories->pluck('name')->toArray(),
            'data' => $categories->pluck('tickets_count')->toArray(),
            'colors' => $categories->pluck('color')->toArray(),
        ];
    }
}
