<?php
//Author: Ng Khang Hao
namespace App\Http\Controllers;

use App\Models\Point;
use App\Models\PointTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\isEmpty;

class PointTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $point_id = $request->query('point_id');
        $reason = $request->query('reason') ?? null;
        $sort = $request->query('sort') ?? 'desc';
        $sort_type = $request->query('sort_type') ?? 'created_at';

        $point = Point::with('user')->find($point_id);

        if(!$point) {
            return redirect()->back()->withErrors(['error' => 'Point record not found.']);
        }
        $transactions = PointTransaction::where('point_id', $point->id)
            ->when($reason, function ($query, $reason) {
                return $query->where('reason', 'like', '%' . $reason . '%');
            })
            ->when($sort_type && $sort, function ($query) use ($sort_type, $sort) {
                return $query->orderBy($sort_type, $sort);
            }, function ($query) {
                return $query->orderByDesc('created_at');
            })
            ->paginate(10)
            ->withQueryString();
        if ($request->ajax()) {
            return view('points._transaction_table', compact('transactions'))->render();
        }

        $pointsAdded = PointTransaction::where('point_id', $point->id)->addedLast30Days()->sum('points_changed');
        $pointsDeducted = PointTransaction::where('point_id', $point->id)->deductedLast30Days()->sum('points_changed');

        return view('admin.points.transactions', compact('transactions', 'point', 'pointsAdded', 'pointsDeducted'));
    }

    public function edit(Request $request) {
        $user = Auth::user();
        $sort = $request->query('sort') ?? 'desc';
        $sort_type = $request->query('sort_type') ?? 'created_at';

        $point = Point::where('user_id', $user->id)->firstOrFail();

        $transactions = PointTransaction::where('point_id', $point->id)
            ->when($sort_type && $sort, function ($query) use ($sort_type, $sort) {
                return $query->orderBy($sort_type, $sort);
            }, function ($query) {
                return $query->orderByDesc('created_at');
            })
            ->paginate(10)
            ->withQueryString();

        return view('points.transactions', compact('point', 'transactions'));
    }

}
