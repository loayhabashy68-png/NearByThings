<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ===== بطاقات الأرقام =====
        $stats = [
            'items' => Item::count(),
            'items_week' => Item::where('created_at', '>=', now()->subWeek())->count(),
            'active_requests' => DB::table('requests')->whereIn('status', ['waiting', 'approved', 'received'])->count(),
            'users' => User::count(),
            'users_month' => User::where('created_at', '>=', now()->subMonth())->count(),
        ];

        $byType = Item::select('transaction_type', DB::raw('count(*) as total'))
            ->groupBy('transaction_type')
            ->pluck('total', 'transaction_type');

        $types = [];
        foreach (['sale' => 'بيع', 'rent' => 'تأجير', 'exchange' => 'تبادل'] as $key => $label) {
            $count = (int) ($byType[$key] ?? 0);
            $types[$key] = [
                'label' => $label,
                'count' => $count,
                'percent' => $stats['items'] > 0 ? round($count * 100 / $stats['items']) : 0,
            ];
        }

        $from = now()->subDays(29)->startOfDay();
        $perDay = Item::where('created_at', '>=', $from)
            ->get(['created_at'])
            ->groupBy(fn ($item) => $item->created_at->toDateString())
            ->map->count();

        $daily = [];
        for ($i = 0; $i < 30; $i++) {
            $day = $from->copy()->addDays($i)->toDateString();
            $daily[] = (int) ($perDay[$day] ?? 0);
        }

        // ===== اقتراحات التصنيفات =====
        $suggestions = Category::where('state', 'new')
            ->withCount('items')
            ->latest()
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'types' => $types,
            'daily' => $daily,
            'suggestions' => $suggestions,
        ]);
    }
}
