<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Summary counts (todo/doing/review/done)
        $counts = Task::where('assigned_to', $userId)
            ->selectRaw("
                SUM(CASE WHEN status='todo' THEN 1 ELSE 0 END) as todo,
                SUM(CASE WHEN status='doing' THEN 1 ELSE 0 END) as doing,
                SUM(CASE WHEN status='review' THEN 1 ELSE 0 END) as review,
                SUM(CASE WHEN status='done' THEN 1 ELSE 0 END) as done
            ")
            ->first();

        // Upcoming tasks (status != done) due_date terdekat (null di bawah)
        $upcoming = Task::where('assigned_to', $userId)
            ->where('status', '!=', 'done')
            ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('counts', 'upcoming'));
    }
}
