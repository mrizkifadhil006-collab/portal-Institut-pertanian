<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Komoditas</title>
</head>
<body>
    <h1>Kelola Komoditas</h1>
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($commodities as $commodity)
                <tr>
                    <td>{{ $commodity->title }}</td>
                    <td>{{ $commodity->plot_location }}</td>
                    <td>{{ $commodity->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $commodities->links() }}
</body>
</html>