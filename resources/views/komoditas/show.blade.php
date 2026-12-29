<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $commodity->title }}</title>
</head>
<body>
    <a href="{{ route('commodities.index') }}">Kembali ke Katalog</a>
    <h1>{{ $commodity->title }}</h1>
    <p>Lokasi Blok: {{ $commodity->plot_location }}</p>
    @if ($commodity->variety)
        <p>Varietas: {{ $commodity->variety }}</p>
    @endif
    @if ($commodity->planting_season)
        <p>Musim Tanam: {{ $commodity->planting_season }}</p>
    @endif
    <div>{!! nl2br(e($commodity->description)) !!}</div>
</body>
</html>