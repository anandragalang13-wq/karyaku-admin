<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request, SupabaseService $sb)
    {
        $q = SupabaseService::cleanSearch($request->query('q'));
        $peran = $request->query('peran'); // penulis | pembaca
        $page = max(1, (int) $request->query('page', 1));
        $perPage = (int) config('karyaku.per_page');

        $params = ['order' => 'created_at.desc'];
        if ($q !== '') {
            $params['or'] = '(name.ilike.*' . $q . '*,email.ilike.*' . $q . '*,pen_name.ilike.*' . $q . '*)';
        }
        if ($peran === 'penulis') {
            $params['is_writer'] = 'eq.true';
        } elseif ($peran === 'pembaca') {
            $params['is_writer'] = 'eq.false';
        }

        $res = $sb->select('users', $params, $perPage, ($page - 1) * $perPage);

        return view('users.index', [
            'users' => $res['data'],
            'page' => $page,
            'pages' => (int) max(1, ceil($res['total'] / $perPage)),
            'total' => $res['total'],
            'q' => $q,
            'peran' => $peran,
        ]);
    }
}
