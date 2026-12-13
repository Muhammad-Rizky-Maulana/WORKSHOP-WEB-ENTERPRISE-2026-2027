<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna | BrewPoint</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f5f3ef;
            color: #35291f;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        label {
            display: block;
            margin: 17px 0 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8d0c8;
            border-radius: 8px;
            font-size: 15px;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 16px;
            border: 0;
            border-radius: 8px;
            background: #65432f;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .secondary {
            background: #777;
        }

        .error {
            margin-top: 15px;
            color: #a22;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Tambah Pengguna</h1>

    <div class="card">

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <label for="name">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >

            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            <label for="role">Role Pengguna</label>
            <select id="role" name="role" required>
                <option value="">-- Pilih Role --</option>

                <option value="admin" @selected(old('role') === 'admin')>
                    Admin
                </option>

                <option value="pemilik" @selected(old('role') === 'pemilik')>
                    Pemilik
                </option>

                <option value="kasir" @selected(old('role') === 'kasir')>
                    Kasir
                </option>

                <option value="pelanggan" @selected(old('role') === 'pelanggan')>
                    Pelanggan
                </option>
            </select>

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                minlength="8"
                required
            >

            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                minlength="8"
                required
            >

            <button type="submit" class="button">
                Simpan Pengguna
            </button>

            <a href="{{ route('admin.users.index') }}" class="button secondary">
                Batal
            </a>

        </form>

    </div>
</div>
</body>
</html>