@extends('layouts.app')

@section('title', 'Detail Pemasok: ' . $partner->name)

@section('content')

    <div class="action-buttons-header">
        <a href="{{ route('partners.index') }}" class="button-kembali">&larr; Kembali ke Daftar</a>

        <div class="action-buttons">
            <a href="{{ route('partners.edit', $partner->id) }}" class="button-edit">Edit Pemasok</a>

            <form action="{{ route('partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pemasok ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button-delete">Hapus Pemasok</button>
            </form>
        </div>
    </div>

    <h1>Detail: {{ $partner->name }}</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-section">
        <div class="form-section-header">Informasi Utama</div>
        <div class="form-row">
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>Nama Pemasok</label>
                    <p>{{ $partner->name }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Referensi Internal</label>
                    <p>{{ $partner->internal_ref ?? '-' }}</p>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>TIN / NPWP</label>
                    <p>{{ $partner->tin_npwp ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Mata Uang</label>
                    <p>{{ $partner->currency_type ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">Informasi Kontak</div>
        <div class="form-row">
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>Nama Kontak</label>
                    <p>{{ $partner->contact_name ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Email</label>
                    <p>{{ $partner->email ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Website</label>
                    <p>{{ $partner->website ?? '-' }}</p>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>Nama Bank</label>
                    <p>{{ $partner->bank_name ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Metode Pembayaran</label>
                    <p>{{ $partner->payment_method ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Termin Pembayaran</label>
                    <p>{{ $partner->payment_term ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    @endsection