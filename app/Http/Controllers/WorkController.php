<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    private const STATUSES = ['pending', 'approved', 'rejected', 'draft'];
    private const CATEGORIES = ['Novel', 'Puisi', 'Cerpen'];

    public function index(Request $request, SupabaseService $sb)
    {
        $status = $request->query('status', 'pending');
        $category = $request->query('category');
        $q = SupabaseService::cleanSearch($request->query('q'));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = (int) config('karyaku.per_page');

        $params = [
            'select' => 'id,title,author,category,cover_asset,approval_status,views_count,rating,created_at,submitted_at',
            'order' => 'created_at.desc',
        ];
        if (in_array($status, self::STATUSES, true)) {
            $params['approval_status'] = 'eq.' . $status;
        } else {
            $status = 'semua';
        }
        if (in_array($category, self::CATEGORIES, true)) {
            $params['category'] = 'eq.' . $category;
        }
        if ($q !== '') {
            $params['or'] = '(title.ilike.*' . $q . '*,author.ilike.*' . $q . '*)';
        }

        $res = $sb->select('books', $params, $perPage, ($page - 1) * $perPage);

        $counts = collect($sb->select('books', ['select' => 'approval_status'])['data'])
            ->countBy('approval_status');

        return view('works.index', [
            'works' => $res['data'],
            'page' => $page,
            'pages' => (int) max(1, ceil($res['total'] / $perPage)),
            'total' => $res['total'],
            'status' => $status,
            'category' => $category,
            'q' => $q,
            'counts' => [
                'semua' => $counts->sum(),
                'pending' => (int) ($counts['pending'] ?? 0),
                'approved' => (int) ($counts['approved'] ?? 0),
                'rejected' => (int) ($counts['rejected'] ?? 0),
                'draft' => (int) ($counts['draft'] ?? 0),
            ],
        ]);
    }

    public function show(string $id, SupabaseService $sb)
    {
        $book = $sb->find('books', $id);
        abort_if(!$book, 404);

        $reviews = $sb->select('reviews', [
            'book_id' => 'eq.' . $id,
            'order' => 'created_at.desc',
        ], 20)['data'];

        return view('works.show', ['b' => $book, 'reviews' => $reviews]);
    }

    public function approve(string $id, SupabaseService $sb)
    {
        $sb->update('books', ['id' => 'eq.' . $id], [
            'approval_status' => 'approved',
            'approved_at' => now()->utc()->toIso8601String(),
            'rejection_reason' => null,
        ]);

        return redirect()->route('works.show', $id)->with('ok', 'Karya disetujui dan sekarang tampil di aplikasi.');
    }

    public function reject(string $id, Request $request, SupabaseService $sb)
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $sb->update('books', ['id' => 'eq.' . $id], [
            'approval_status' => 'rejected',
            'rejection_reason' => $data['alasan'],
            'approved_at' => null,
        ]);

        return redirect()->route('works.show', $id)->with('ok', 'Karya ditolak. Alasan akan terlihat oleh penulis.');
    }

    public function destroy(string $id, SupabaseService $sb)
    {
        $sb->delete('reviews', ['book_id' => 'eq.' . $id]);
        $sb->delete('books', ['id' => 'eq.' . $id]);

        return redirect()->route('works.index', ['status' => 'semua'])->with('ok', 'Karya berhasil dihapus.');
    }
}
