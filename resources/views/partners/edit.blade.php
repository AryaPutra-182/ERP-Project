@extends('layouts.app')

@section('title', 'Edit Pemasok: ' . $partner->name)

@section('content')

    <h1>Edit: {{ $partner->name }}</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PATCH') <div class="form-section">
            <div class="form-section-header">Informasi Utama</div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="name">Nama Pemasok</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $partner->name) }}">
                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="internal_ref">Referensi Internal</label>
                        <input type="text" id="internal_ref" name="internal_ref" value="{{ old('internal_ref', $partner->internal_ref) }}">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="tin_npwp">TIN / NPWP</label>
                        <input type="text" id="tin_npwp" name="tin_npwp" value="{{ old('tin_npwp', $partner->tin_npwp) }}">
                        @error('tin_npwp') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Mata Uang</label>
                        <div class="radio-group">
                            <label>
                                <input type="radio" name="currency_type" value="Lokal" {{ old('currency_type', $partner->currency_type) == 'Lokal' ? 'checked' : '' }}> Lokal
                            </label>
                            <label>
                                <input type="radio" name="currency_type" value="Internasional" {{ old('currency_type', $partner->currency_type) == 'Internasional' ? 'checked' : '' }}> Internasional
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-header">Informasi Kontak</div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="contact_name">Nama Kontak</label>
                        <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name', $partner->contact_name) }}">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" value="{{ old('email', $partner->email) }}">
                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" value="{{ old('website', $partner->website) }}">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="bank_name">Nama Bank</label>
                        <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $partner->bank_name) }}">
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <input type="text" id="payment_method" name="payment_method" value="{{ old('payment_method', $partner->payment_method) }}">
                    </div>
                    <div class="form-group">
                        <label for="payment_term">Termin Pembayaran</label>
                        <input type="text" id="payment_term" name="payment_term" value="{{ old('payment_term', $partner->payment_term) }}" placeholder="cth: Net 30 Hari">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-header">Dokumen Pendukung</div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="npwp_file_url">Upload NPWP Baru (Opsional)</label>
                        @if($partner->npwp_file_url)
                            <p>File saat ini: <a href="{{ $partner->npwp_file_url }}" target="_blank">Lihat File</a></p>
                        @endif
                        <input type="file" id="npwp_file_url" name="npwp_file_url" class="form-input-file">
                        @error('npwp_file_url') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="siup_nib_file_url">Upload SIUP/NIB Baru (Opsional)</label>
                        @if($partner->siup_nib_file_url)
                            <p>File saat ini: <a href="{{ $partner->siup_nib_file_url }}" target="_blank">Lihat File</a></p>
                        @endif
                        <input type="file" id="siup_nib_file_url" name="siup_nib_file_url" class="form-input-file">
                        @error('siup_nib_file_url') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-header">Status & Catatan</div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="Aktif" {{ old('status', $partner->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status', $partner->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="notes">Catatan Tambahan</label>
                        <textarea id="notes" name="notes">{{ old('notes', $partner->notes) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer-buttons">
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>

@endsection