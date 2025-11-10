@extends('layouts.app')

@section('title', 'PO Detail: ' . ($po->name ?? $po->id))

@section('content')

    <div class="action-buttons-header">
        <h1>Purchase Order Details</h1>

        <button onclick="window.print()" class="button-print">
            Print PO
        </button>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="action-buttons-group">
        <button class="button-action-status">Status: {{ ucfirst($po->status) }}</button>

        <form action="{{ route('purchase_orders.confirm', $po->id) }}" method="POST">
    @csrf
    <button type="submit" class="button-action-confirm">Confirmed Order</button>
</form>
        <form action="{{ route('purchase_orders.receive', $po->id) }}" method="POST">
    @csrf
    <button type="submit" class="button-action-receive">Received Order</button>
</form>
        <form action="{{ route('purchase_orders.cancel', $po->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan order ini?');">
    @csrf
    <button type="submit" class="button-action-cancel">Cancel</button>
</form>
    </div>


    <div class="form-section">
        <div class="form-row">
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>Pemasok</label>
                    <p>{{ $po->partner->name ?? 'N/A' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Referensi RFQ</label>
                    <p>{{ $po->vendor_reference ?? '-' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Tanggal PO</label>
                    <p>{{ $po->po_date ? \Carbon\Carbon::parse($po->po_date)->format('d F Y') : '-' }}</p>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group-readonly">
                    <label>Mata Uang</label>
                    <p>{{ $po->currency ?? 'IDR' }}</p>
                </div>
                <div class="form-group-readonly">
                    <label>Lokasi Pengiriman</label>
                    <p>{{ $po->shipping_location ?? 'Gudang Utama' }}</p>
                </div>
            </div>
        </div>
        <div class="form-group-readonly" style="margin-top: 15px;">
            <label>Note</label>
            <p>{{ $po->notes ?? '-' }}</p>
        </div>
    </div>

    <div class="form-section">
        <div class="form-section-header">Ordered Items</div>

        <table class="po-item-list">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($po->lines as $line)
                <tr>
                    <td>{{ $line->product->name ?? 'Produk Dihapus' }}</td>
                    <td>{{ $line->description }}</td>
                    <td style="text-align: right;">{{ $line->quantity }}</td>
                    <td style="text-align: right;">Rp {{ number_format($line->price_unit, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($line->price_subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">Grand Total</td>
                    <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

@endsection