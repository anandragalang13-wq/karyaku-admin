@props(['nilai' => null, 'format' => 'd M Y'])
@if ($nilai){{ \Carbon\Carbon::parse($nilai)->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat($format) }}@else - @endif
