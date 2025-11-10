@extends('layouts.app')

@section('title', 'Edit: ' . $product->name)

@section('content')

    <h1>Edit: {{ $product->name }}</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        
        @csrf
        @method('PATCH') <div class="form-layout">
            
            <div class="form-column-left">
                
                <div class="form-group">
                    <label for="name">Nama Produk/Bahan</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}">
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tipe Produk</label>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="product_type[]" value="Barang" {{ in_array('Barang', old('product_type', $product->product_type ?? [])) ? 'checked' : '' }}> Barang
                        </label>
                        <label>
                            <input type="checkbox" name="product_type[]" value="Makanan" {{ in_array('Makanan', old('product_type', $product->product_type ?? [])) ? 'checked' : '' }}> Makanan
                        </label>
                        <label>
                            <input type="checkbox" name="product_type[]" value="Layanan" {{ in_array('Layanan', old('product_type', $product->product_type ?? [])) ? 'checked' : '' }}> Layanan
                        </label>
                    </div>
                    @error('product_type')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                @if (!$product->is_material)
                <div class="form-group">
                    <label for="price">Harga Jual</label>
                    <input type="number" id="price" name="list_price" value="{{ old('list_price', $product->list_price) }}">
                    @error('list_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                @endif

                <div class="form-group">
                    <label for="cost">Cost</label>
                    <input type="number" id="cost" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}">
                    @error('cost_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $product->kategori) }}">
                    @error('kategori')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="referensi">Referensi</label>
                    <input type="text" id="referensi" name="referensi" value="{{ old('referensi', $product->referensi) }}">
                    @error('referensi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-column-right">
                
                <div class="form-group image-upload-area">
                    <label for="image_file">Ganti Gambar (Opsional)</label>
                    <div class="image-upload-preview" onclick="document.getElementById('image_file').click()">
                        <img id="image_preview" src="{{ $product->image_url ?? '' }}" alt="Image Preview" style="{{ $product->image_url ? 'display:block;' : 'display:none;' }}">
                        <span id="placeholder_icon" class="placeholder-icon" style="{{ $product->image_url ? 'display:none;' : 'display:block;' }}">📷</span>
                    </div>
                    <input type="file" id="image_file" name="image_file" accept="image/*" style="display:none;" onchange="previewImage(event)">
                    @error('image_file')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea id="notes" name="notes">{{ old('notes', $product->notes) }}</textarea>
                </div>
            </div>
        </div>

        <div class="submit-button-container">
            <button type="submit">Update</button> </div>
    </form>

    <script>
        // (Script previewImage(event) tetap sama, biarkan saja)
    </script>

@endsection