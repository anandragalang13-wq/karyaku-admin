<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request, SupabaseService $sb)
    {
        $q = SupabaseService::cleanSearch($request->query('q'));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = (int) config('karyaku.per_page');

        $params = ['order' => 'created_at.desc'];
        if ($q !== '') {
            $params['or'] = '(comment.ilike.*' . $q . '*,user_name.ilike.*' . $q . '*)';
        }

        $res = $sb->select('reviews', $params, $perPage, ($page - 1) * $perPage);

        // Petakan book_id -> judul (book_id bertipe text, hanya ambil yang berformat uuid)
        $ids = collect($res['data'])->pluck('book_id')->filter(
            fn ($v) => is_string($v) && preg_match('/^[0-9a-f-]{36}$/i', $v)
        )->unique()->values();

        $titles = [];
        if ($ids->isNotEmpty()) {
            $titles = collect($sb->select('books', [
                'select' => 'id,title',
                'id' => 'in.(' . $ids->implode(',') . ')',
            ])['data'])->pluck('title', 'id')->all();
        }

        return view('reviews.index', [
            'reviews' => $res['data'],
            'titles' => $titles,
            'page' => $page,
            'pages' => (int) max(1, ceil($res['total'] / $perPage)),
            'total' => $res['total'],
            'q' => $q,
        ]);
    }

    public function destroy(string $id, SupabaseService $sb)
    {
        $sb->delete('reviews', ['id' => 'eq.' . $id]);

        return back()->with('ok', 'Ulasan berhasil dihapus.');
    }
}
