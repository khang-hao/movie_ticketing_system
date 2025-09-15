<?php
//Author: Ng Khang Hao
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Point;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PointController extends Controller
{
    public function getUserPoint($id)
    {
        $point = Point::where('user_id', $id)->first();

        if (!$point) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Point not found',
                ],
                404,
            );
        }

        return response()->json(
            [
                'success' => true,
                'data' => [
                    'id' => $point->id,
                    'points' => $point->points,
                ],
            ],
            200,
        );
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'point_id' => 'required|exists:points,id',
            'adjustment' => 'required|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        $user = User::find($validated['user_id']);
        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        $point = Point::where('id', $validated['point_id'])->first();

        if (!$point) {
            return response()->json(['error' => 'Point record not found.'], 404);
        }

        if ($user->isCustomer() && $point->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }
        
        $adjustPoint = $point->points + $validated['adjustment'];

        if($adjustPoint < 0) {
            return response()->json(['error' => 'Adjusted Points exceed the available value. Point: '. $point->points ], 404);
        }

        $point->points = $adjustPoint;
        $point->log_reason = $validated['reason'] ?? 'System Changes';

        if ($point->save()) {
            return response()->json(['message' => 'Points adjusted successfully.', 'points' => $point->points]);
        } else {
            return response()->json(['error' => 'Failed to adjust points.'], 500);
        }
    }
}
