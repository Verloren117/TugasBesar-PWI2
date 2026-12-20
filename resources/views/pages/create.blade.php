<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Halaman - Project Circulation</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: radial-gradient(circle at top, #10324d 0%, #07131f 65%);
            color: #e6f7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .card {
            width: 100%;
            max-width: 640px;
            background: rgba(13, 34, 54, 0.92);
            border: 1px solid #26648c;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #1e4b6e;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #7ef2ff;
        }

        .sub {
            margin: 4px 0 0;
            font-size: 13px;
            color: #9bc7dc;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #bfefff;
            margin-bottom: 6px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #2a658a;
            background: #081927;
            color: #e6f7ff;
            font-size: 14px;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #38e8ff;
            box-shadow: 0 0 0 3px rgba(56, 232, 255, 0.16);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 8px;
            background: #081927;
            border: 1px solid #1e4b6e;
            margin-bottom: 22px;
        }

        .check-row label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
        }

        .error-box {
            background: rgba(127, 29, 29, 0.35);
            border: 1px solid #f87171;
            color: #fecaca;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-primary,
        .btn-secondary {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #38e8ff;
        }

        .btn-primary {
            background: #1494b8;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #1cb1d9;
        }

        .btn-secondary {
            background: transparent;
            color: #7ef2ff;
            border-color: #2c6e96;
        }

        .btn-secondary:hover {
            background: rgba(56, 232, 255, 0.1);
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="header">
            <div>
                <h1>Tambah Halaman</h1>
                <p class="sub">Project Circulation • Katalog &amp; Marker AR (1–54)</p>
            </div>
            <a class="btn-secondary" href="{{ route('pages.index') }}">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pages.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="page_number">Nomor Halaman</label>
                <input id="page_number" type="text" name="page_number" value="{{ old('page_number') }}"
                    placeholder="Contoh: 15-16 atau 53" required>
            </div>

            <div class="field">
                <label for="title">Judul</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}"
                    placeholder="Contoh: Pertukaran Gas di Paru-Paru" required>
            </div>

            <div class="field">
                <label for="marker_code">Kode Marker</label>
                <input id="marker_code" type="text" name="marker_code" value="{{ old('marker_code') }}"
                    placeholder="Contoh: MKR-15">
            </div>

            <div class="field">
                <label for="summary">Ringkasan</label>
                <textarea id="summary" name="summary"
                    placeholder="Ringkasan fisiologi atau adegan halaman...">{{ old('summary') }}</textarea>
            </div>

            <div class="check-row">
                <input id="is_ar_ready" type="checkbox" name="is_ar_ready" value="1" {{ old('is_ar_ready') ? 'checked' : '' }}>
                <label for="is_ar_ready">Marker AR Siap</label>
            </div>

            <div class="actions">
                <button class="btn-primary" type="submit">Simpan Halaman</button>
                <a class="btn-secondary" href="{{ route('pages.index') }}">Batal</a>
            </div>
        </form>
    </div>
</body>

</html>