<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Halaman</title>
</head>

<body style="font-family: Arial, sans-serif; padding: 24px;">
    <h1>Edit Halaman</h1>
    @if ($errors->any())
        <ul style="color:red;">@foreach ($errors->all() as $err)
        <li>{{ $err }}</li>@endforeach
        </ul>
    @endif
    <form action="{{ route('pages.update', $page) }}" method="POST">
        @csrf
        @method('PUT')
        <p><label>Nomor Halaman: <input type="text" name="page_number"
                    value="{{ old('page_number', $page->page_number) }}" required></label></p>
        <p><label>Judul: <input type="text" name="title" value="{{ old('title', $page->title) }}" required></label></p>
        <p><label>Kode Marker: <input type="text" name="marker_code"
                    value="{{ old('marker_code', $page->marker_code) }}"></label></p>
        <p><label>Ringkasan:<br><textarea name="summary" rows="4"
                    cols="40">{{ old('summary', $page->summary) }}</textarea></label></p>
        <p><label><input type="checkbox" name="is_ar_ready" value="1" {{ old('is_ar_ready', $page->is_ar_ready) ? 'checked' : '' }}> Marker AR Siap</label></p>
        <button type="submit">Update</button>
        <a href="{{ route('pages.index') }}">Kembali</a>
    </form>
</body>

</html>