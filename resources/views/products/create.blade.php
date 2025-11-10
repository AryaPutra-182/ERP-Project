@extends('layouts.app')

@section('title', 'Buat Produk Baru')

@section('content')

    <?php
        $type = request('type', 'product'); 
        $isMaterial = ($type == 'material');
        $title = $isMaterial ? 'Buat Bahan Baru' : 'Buat Produk Baru';
        $nameLabel = $isMaterial ? 'Nama Bahan' : 'Nama Produk';
    ?>

    <h1>{{ $title }}</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.store', ['type' => $type]) }}" method="POST" enctype="multipart/form-data">
        
        @csrf
        <input type="hidden" name="is_material" value="{{ $isMaterial ? '1' : '0' }}">

        <div class="form-layout">
            
            <div class="form-column-left">
                
                <div class="form-group">
                    <label for="name">{{ $nameLabel }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}">
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tipe Produk</label>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="product_type[]" value="Barang" {{ in_array('Barang', old('product_type', [])) ? 'checked' : '' }}> Barang
                        </label>
                        <label>
                            <input type="checkbox" name="product_type[]" value="Makanan" {{ in_array('Makanan', old('product_type', [])) ? 'checked' : '' }}> Makanan
                        </label>
                        <label>
                            <input type="checkbox" name="product_type[]" value="Layanan" {{ in_array('Layanan', old('product_type', [])) ? 'checked' : '' }}> Layanan
                        </label>
                    </div>
                    @error('product_type')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                @if (!$isMaterial)
                <div class="form-group">
                    <label for="price">Harga Jual</label>
                    <input type="number" id="price" name="list_price" value="{{ old('list_price') }}">
                    @error('list_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                @endif

                <div class="form-group">
                    <label for="cost">Cost</label>
                    <input type="number" id="cost" name="cost_price" value="{{ old('cost_price') }}">
                    @error('cost_price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}">
                    @error('kategori')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="referensi">Referensi</label>
                    <input type="text" id="referensi" name="referensi" value="{{ old('referensi') }}">
                    @error('referensi')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-column-right">
                
                <div class="form-group image-upload-area">
                    <label for="image_file">Gambar</label>
                    <div class="image-upload-preview" onclick="document.getElementById('image_file').click()">
                        <img id="image_preview" src="" alt="Image Preview" style="display:none;">
                        <span id="placeholder_icon" class="placeholder-icon">📷</span>
                    </div>
                    <input type="file" id="image_file" name="image_file" accept="image/*" style="display:none;" onchange="previewImage(event)">
                    @error('image_file')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="submit-button-container">
            <button type="submit">Submit</button>
        </div>
    </form>

    <script>
        // Script ini untuk preview gambar
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('image_preview');
                output.src = reader.result;
                output.style.display = 'block';
                document.getElementById('placeholder_icon').style.display = 'none';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

@endsection