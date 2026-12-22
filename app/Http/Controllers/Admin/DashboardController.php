<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exercise;
use App\Models\Feedback;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_exercises' => Exercise::count(),
            'active_exercises' => Exercise::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'pending_feedbacks' => Feedback::where('status', 'pending')->count(),
            'total_users' => User::count(),
            'pt_count' => User::where('role', 'pt')->count(),
        ];

        $pendingFeedbacks = Feedback::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentExercises = Exercise::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingFeedbacks', 'recentExercises'));
    }
}