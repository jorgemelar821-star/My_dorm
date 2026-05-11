<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    // Constructor removed to use route-based role middleware

    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        try {
            if ($booking->owner_id !== Auth::id()) {
                return response()->json([
                    'message' => 'You are not authorized to update this booking.',
                ], 403);
            }

            $validated = $request->validate([
                'status' => ['required', 'in:confirmed,rejected'],
            ]);

            if ($booking->status !== 'pending') {
                return response()->json([
                    'message' => 'Only pending bookings can be updated.',
                ], 422);
            }

            $booking->update([
                'status' => $validated['status'],
            ]);

            return response()->json([
                'message' => 'Booking status updated successfully.',
                'booking' => [
                    'id' => $booking->id,
                    'status' => $booking->status,
                ],
                'stats' => [
                    'activeBookings' => Booking::where('owner_id', Auth::id())->where('status', 'confirmed')->count(),
                    'pendingBookings' => Booking::where('owner_id', Auth::id())->where('status', 'pending')->count(),
                ],
            ]);
        } catch (Throwable $exception) {
            Log::error('Booking status update error: ' . $exception->getMessage(), ['exception' => $exception]);
            return response()->json([
                'message' => 'Could not update booking status. Please try again.',
            ], 500);
        }
    }
}
