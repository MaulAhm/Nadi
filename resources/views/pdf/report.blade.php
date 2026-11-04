<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1b2559; }
    h1 { font-size: 20px; margin: 0 0 4px; }
    h2 { font-size: 14px; margin: 22px 0 6px; }
    .muted { color: #5b6486; }
    .score { font-size: 40px; font-weight: bold; margin: 14px 0 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
    th, td { text-align: left; padding: 6px 8px; border-bottom: 1px solid #dce1ec; vertical-align: top; }
    .bar { background: #e6e9f2; height: 8px; width: 160px; }
    .bar i { display: block; height: 8px; background: #1b2559; }
    ul { margin: 4px 0 0 16px; padding: 0; }
</style>
</head>
<body>
    <h1>{{ $umkm->name }}</h1>
    <div class="muted">{{ $industry }}, {{ $age }}. Dibuat {{ now()->translatedFormat('j F Y') }}.</div>
    @unless($assessment->isFinished())
        <p class="muted">Hasil sementara: belum semua anggota usaha mengisi asesmen.</p>
    @endunless

    <div class="score">{{ $percent }} dari 100</div>
    <div>Kondisi: {{ ['baik' => 'Baik', 'cukup' => 'Cukup', 'kurang' => 'Kurang'][$status] }}</div>

    <h2>Skor per faktor</h2>
    <table>
        @foreach($factors as $f)
            <tr>
                <td style="width:32%">{{ $f['name'] }}</td>
                <td style="width:30%"><div class="bar"><i style="width: {{ $f['percent'] }}%"></i></div></td>
                <td>{{ $f['percent'] }} ({{ $f['score'] }} dari 5)</td>
            </tr>
        @endforeach
    </table>

    <h2>Rekomendasi, dari faktor yang paling lemah</h2>
    @foreach(collect($factors)->sortBy('score') as $f)
        @if($f['recommendation'])
            <p><strong>{{ $f['name'] }}: {{ $f['recommendation']['headline'] }}</strong><br>
            {{ $f['recommendation']['insight'] }}</p>
            <ul>
                @foreach($f['recommendation']['actions'] as $a)<li>{{ $a }}</li>@endforeach
            </ul>
        @endif
    @endforeach
</body>
</html>
