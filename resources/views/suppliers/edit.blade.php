<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier - Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f7fc;
            color: #26364a;
        }

        .container {
            max-width: 850px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px #dce5ef;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d7e1ed;
            border-radius: 8px;
            margin-top: 8px;
            margin-bottom: 18px;
        }

        button, .back {
            display: inline-block;
            background: #315f91;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #8999aa;
            margin-left: 8px;
        }

        .error {
            color: #c0392b;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <h1>Edit Supplier</h1>
        <p>Perbarui informasi supplier Stockify.</p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/suppliers/' . $supplier->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Supplier</label>
            <input type="text" name="name"
                value="{{ old('name', $supplier->name) }}" required>

            <label>Nama Perusahaan</label>
            <input type="text" name="company"
                value="{{ old('company', $supplier->company) }}">

            <label>Nomor Telepon</label>
            <input type="text" name="phone"
                value="{{ old('phone', $supplier->phone) }}" required>

            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email', $supplier->email) }}">

            <label>Alamat</label>
            <textarea name="address" rows="4">{{ old('address', $supplier->address) }}</textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ url('/suppliers') }}" class="back">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
