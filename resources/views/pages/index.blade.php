<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Project Circulation - Daftar Halaman</title>
    <style>
        body { font-family: Arial, sans-serif; background: #07131f; color: #e6f7ff; padding: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; background: #0d2236; }
        th, td { border: 1px solid #1e4b6e; padding: 10px; text-align: left; }
        a, button { color: #38e8ff; background: #12324d; border: 1px solid #38e8ff; padding: 6px 10px; text-decoration: none; border-radius: 4px; cursor: pointer; }
        .alert { background: #0f3d2e; border: 1px solid #34d399; padding: 10px; margin-bottom: 12px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Project Circulation (54 Halaman)</h1>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    <a href="{{ route('pages.create') }}">+ Tambah Halaman</a>

    <table>
        <thead>
            <tr>
                <th>Halaman</th>
                <th>Judul</th>
                <th>Marker AR</th>
                <th>Status AR</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td>{{ $page->page_number }}</td>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->marker_code ?? '-' }}</td>
                    <td>{{ $page->is_ar_ready ? 'Siap' : 'Draft' }}</td>
                    <td>
                        <a href="{{ route('pages.edit', $page) }}">Edit</a>
                        <form action="{{ route('pages.destroy', $page) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus halaman ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 16px;">{{ $pages->links() }}</div>
</body>
</html>