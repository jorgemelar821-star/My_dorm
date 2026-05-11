<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Constructor removed to use route-based role middleware

    public function index()
    {
        $student = Auth::user();

        $activeBookings = Booking::where('student_id', $student->id)
            ->where('status', 'confirmed')->count();
        $pendingBookings = Booking::where('student_id', $student->id)
            ->where('status', 'pending')->count();

        $recentBookings = Booking::where('student_id', $student->id)
            ->with(['property', 'owner'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('student.dashboard', compact('activeBookings', 'pendingBookings', 'recentBookings'));
    }
}
