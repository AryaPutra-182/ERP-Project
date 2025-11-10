@extends('layouts.app')

@section('title', 'Daftar RFQ')

@section('content')

    <h1>Daftar RFQ (Purchase Orders)</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('purchase_orders.create') }}" class="button-tambah">
        + Buat RFQ Baru
    </a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nomor RFQ</th>
                <th>Pemasok</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseOrders as $po)
            <tr>
                <td>{{ $po->name ?? $po->id }}</td>
                <td>{{ $po->partner->name ?? 'N/A' }}</td>
                <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    <span class="badge badge-product">
                        {{ ucfirst($po->status) }}
                    </span>
                </td>
                <td style="text-align: center;">
                    <a href="{{ route('purchase_orders.show', $po->id) }}" class="table-action-button">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection