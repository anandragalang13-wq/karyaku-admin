<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Klien tipis untuk Supabase REST (PostgREST) memakai service_role key,
 * sehingga admin boleh membaca/mengubah semua baris (melewati RLS).
 */
class SupabaseService
{
    private function client(array $extraHeaders = []): PendingRequest
    {
        $url = config('karyaku.supabase.url');
        $key = config('karyaku.supabase.service_key');

        if (!$url || !$key) {
            throw new RuntimeException('SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY belum diisi di file .env');
        }

        return Http::baseUrl(rtrim($url, '/') . '/rest/v1')
            ->withHeaders(array_merge([
                'apikey' => $key,
                'Authorization' => 'Bearer ' . $key,
            ], $extraHeaders))
            ->acceptJson()
            ->timeout(20);
    }

    private function check(Response $r): Response
    {
        if ($r->failed()) {
            $msg = $r->json('message') ?? $r->body();
            throw new RuntimeException('Supabase error (' . $r->status() . '): ' . $msg);
        }
        return $r;
    }

    /**
     * @return array{data: array, total: int}
     */
    public function select(string $table, array $params = [], int $limit = 1000, int $offset = 0): array
    {
        $query = array_merge(['select' => '*'], $params, ['limit' => $limit, 'offset' => $offset]);

        $r = $this->check($this->client(['Prefer' => 'count=exact'])->get($table, $query));
        $rows = $r->json() ?? [];

        $range = (string) $r->header('Content-Range'); // contoh: "0-14/42"
        $total = count($rows);
        if (str_contains($range, '/')) {
            $part = substr($range, strrpos($range, '/') + 1);
            if (ctype_digit($part)) {
                $total = (int) $part;
            }
        }

        return ['data' => $rows, 'total' => $total];
    }

    public function find(string $table, string $id): ?array
    {
        $res = $this->select($table, ['id' => 'eq.' . $id], 1);
        return $res['data'][0] ?? null;
    }

    public function count(string $table, array $filters = []): int
    {
        return $this->select($table, array_merge($filters, ['select' => 'id']), 1)['total'];
    }

    public function update(string $table, array $filters, array $values): void
    {
        $this->check(
            $this->client(['Prefer' => 'return=minimal'])
                ->patch($table . '?' . http_build_query($filters), $values)
        );
    }

    public function delete(string $table, array $filters): void
    {
        $this->check(
            $this->client(['Prefer' => 'return=minimal'])
                ->delete($table . '?' . http_build_query($filters))
        );
    }

    /** Bersihkan input pencarian agar tidak merusak sintaks filter PostgREST. */
    public static function cleanSearch(?string $q): string
    {
        return trim((string) preg_replace('/[^\p{L}\p{N}\s\.\-_]/u', '', (string) $q));
    }
}
