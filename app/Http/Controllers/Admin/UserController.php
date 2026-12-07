<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * المستخدمون: استعراض الحسابات
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));

        $users = User::query()
            ->withCount(['items as active_items_count' => fn ($q) => $q->where('state', 'active')])
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")))
            ->orderByDesc('is_admin')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $selected = null;
        $completedDeals = 0;

        if ($request->filled('user')) {
            $selected = User::withCount([
                'items as active_items_count' => fn ($q) => $q->where('state', 'active'),
            ])->find($request->input('user'));

            if ($selected) {
                $completedDeals = DB::table('requests')
                    ->join('items', 'items.id', '=', 'requests.item_id')
                    ->where('requests.status', 'finished')
                    ->where(fn ($q) => $q->where('items.owner_id', $selected->id)->orWhere('requests.requester_id', $selected->id))
                    ->count();
            }
        }

        return view('admin.users', [
            'users' => $users,
            'selected' => $selected,
            'completedDeals' => $completedDeals,
            'totalUsers' => User::count(),
        ]);
    }
}
