<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;

class DashboardController extends Controller
{
    public function index(SupabaseService $sb)
    {
        $books = $sb->select('books', [
            'select' => 'id,title,author,category,cover_asset,approval_status,views_count,created_at,submitted_at',
            'order' => 'created_at.desc',
        ])['data'];

        $byStatus = collect($books)->countBy('approval_status');
        $approved = collect($books)->where('approval_status', 'approved');

        $stats = [
            'users' => $sb->count('users'),
            'writers' => $sb->count('users', ['is_writer' => 'eq.true']),
            'books' => count($books),
            'reviews' => $sb->count('reviews'),
            'views' => (int) $approved->sum('views_count'),
            'pending' => (int) ($byStatus['pending'] ?? 0),
            'approved' => (int) ($byStatus['approved'] ?? 0),
            'rejected' => (int) ($byStatus['rejected'] ?? 0),
        ];

        $top = $approved->sortByDesc('views_count')->take(5)->values();

        $kategori = $approved->countBy('category');

        $pending = collect($books)->where('approval_status', 'pending')
            ->sortBy('submitted_at')->take(5)->values();

        return view('dashboard', [
            'stats' => $stats,
            'topLabels' => $top->pluck('title')->all(),
            'topViews' => $top->pluck('views_count')->map(fn ($v) => (int) $v)->all(),
            'kategoriLabels' => $kategori->keys()->all(),
            'kategoriValues' => $kategori->values()->all(),
            'pending' => $pending,
        ]);
    }
}
