
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Stockify</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f1f6fb;
            color: #183b56;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 32px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(16, 42, 67, .08);
        }

        h2 {
            margin-top: 0;
            color: #102a43;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5e0e9;
            border-radius: 8px;
            background: white;
            color: #183b56;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25, 117, 140, .12);
        }

        .actions {
            margin-top: 25px;
        }

        button, .back {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #176b87;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back {
            background: #64748b;
            margin-left: 8px;
        }

        .error-box {
            color: #b91c1c;
            background: #fef2f2;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Produk</h2>
    <p class="subtitle">Perbarui informasi produk Stockify.</p>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/products/' . $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div>
                <label>Nama Produk</label>
                <input type="text" name="name"
                    value="{{ old('name', $product->name) }}" required>
            </div>

            <div>
                <label>Kategori</label>
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Kode Produk (SKU)</label>
                <input type="text" name="sku"
                    value="{{ old('sku', $product->sku) }}" required>
            </div>

            <div>
                <label>Ukuran</label>
                <input type="text" name="size"
                    value="{{ old('size', $attributeValues['Ukuran'] ?? $product->size) }}">
            </div>

            <div>
                <label>Warna</label>
                <input type="text" name="color"
                    value="{{ old('color', $attributeValues['Warna'] ?? $product->color) }}">
            </div>

            <div>
                <label>Berat</label>
                <input type="number" name="weight" min="0" step="any"
                    value="{{ old('weight', $attributeValues['Berat'] ?? '') }}"
                    placeholder="Masukkan berat produk">
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="price" min="0"
                    value="{{ old('price', $product->price) }}" required>
            </div>

            <div>
                <label>Jumlah Stok</label>
                <input type="number" name="stock" min="0"
                    value="{{ old('stock', $product->stock) }}" required>
            </div>

            <div>
                <label>Minimum Stok</label>
                <input type="number" name="minimum_stock" min="0"
                    value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
            </div>
        </div>

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="/products" class="back">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
