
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

        .image-section {
            margin-top: 25px;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #dbe5ee;
            border-radius: 12px;
        }

        .image-section h3 {
            margin-top: 0;
            color: #102a43;
        }

        .image-preview {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #d5e0e9;
            margin-top: 10px;
            background: #e2e8f0;
        }

        .help-text {
            display: block;
            margin-top: 8px;
            color: #64748b;
            font-size: 13px;
        }

        .remove-image-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding: 13px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 8px;
        }

        .remove-image-option input {
            width: auto;
            margin: 0;
            cursor: pointer;
        }

        .remove-image-option label {
            margin: 0;
            color: #be123c;
            cursor: pointer;
        }

        .remove-help {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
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

    <form action="{{ url('/products/' . $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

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

        <!-- Foto Produk -->
        <div class="image-section">
            <h3>Foto Produk</h3>

            <label>Foto Saat Ini</label>

            @if ($product->image)
                <img
                    id="imagePreview"
                    class="image-preview"
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="Foto {{ $product->name }}">

                <!-- Checkbox Hapus Foto -->
                <div class="remove-image-option">
                    <input
                        type="checkbox"
                        name="remove_image"
                        id="removeImage"
                        value="1">

                    <label for="removeImage">
                        Hapus foto saat ini
                    </label>
                </div>

                <p class="remove-help">
                    Centang jika ingin menghapus foto produk.
                </p>
            @else
                <img
                    id="imagePreview"
                    class="image-preview"
                    src=""
                    alt="Pratinjau foto produk"
                    style="display: none;">

                <p id="noImageText">
                    Produk ini belum memiliki foto.
                </p>
            @endif

            <div style="margin-top: 20px;">
                <label for="productImage">Pilih Foto Baru</label>

                <input
                    type="file"
                    name="image"
                    id="productImage"
                    accept=".jpg,.jpeg,.png,.webp">

                <small class="help-text">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </small>
            </div>
        </div>

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="/products" class="back">Kembali</a>
        </div>
    </form>
</div>

<script>
    const imageInput = document.getElementById('productImage');
    const imagePreview = document.getElementById('imagePreview');
    const noImageText = document.getElementById('noImageText');
    const removeImage = document.getElementById('removeImage');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        // Jika memilih foto baru, batalkan pilihan hapus foto
        if (removeImage) {
            removeImage.checked = false;
        }

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = 'block';

        if (noImageText) {
            noImageText.style.display = 'none';
        }
    });

    // Jika checkbox hapus dicentang, kosongkan preview
    if (removeImage) {
        removeImage.addEventListener('change', function () {
            if (this.checked && !imageInput.files.length) {
                imagePreview.style.display = 'none';
            } else if (!this.checked && !imageInput.files.length) {
                imagePreview.style.display = 'block';
            }
        });
    }
</script>

</body>
</html>
