<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Komoditas Kebun Percobaan</title>
</head>
<body>
    <h1>Katalog Komoditas Kebun Percobaan</h1>

    <form method="GET" action="{{ route('commodities.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi blok...">
        <button type="submit">Cari</button>
    </form>

    @forelse ($commodities as $commodity)
        <article>
            <h2><a href="{{ route('commodities.show', $commodity->slug) }}">{{ $commodity->title }}</a></h2>
            <p>Lokasi: {{ $commodity->plot_location }}</p>
            @if ($commodity->variety)
                <p>Varietas: {{ $commodity->variety }}</p>
            @endif
            <p>{{ \Illuminate\Support\Str::limit($commodity->description, 160) }}</p>
        </article>
    @empty
        <p>Belum ada komoditas yang dipublikasikan.</p>
    @endforelse

    {{ $commodities->links() }}
</body>
</html>