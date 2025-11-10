@extends('layouts.app')

@section('title', 'Buat PO/RFQ Baru')

@section('content')

    <h1>Purchase Order Details</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <strong>Error!</strong> Gagal menyimpan.
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchase_orders.store') }}" method="POST" x-data="rfqForm()">
        @csrf

        <div class="form-section">
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="partner_id">Pemasok</label>
                        <select id="partner_id" name="partner_id" required>
                            <option value="">Pilih Pemasok...</option>
                            @foreach($partners as $partner)
                                <option value="{{ $partner->id }}" {{ old('partner_id') == $partner->id ? 'selected' : '' }}>
                                    {{ $partner->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="vendor_reference">Referensi RFQ</label>
                        <input type="text" id="vendor_reference" name="vendor_reference" value="{{ old('vendor_reference') }}">
                    </div>
                    <div class="form-group">
                        <label for="po_date">Tanggal PO</label>
                        <input type="date" id="po_date" name="po_date" value="{{ old('po_date', date('Y-m-d')) }}" class="form-input-file">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="currency">Mata Uang</label>
                        <input type="text" id="currency" name="currency" value="{{ old('currency', 'IDR') }}">
                    </div>
                    <div class="form-group">
                        <label for="shipping_location">Lokasi Pengiriman</label>
                        <input type="text" id="shipping_location" name="shipping_location" value="{{ old('shipping_location', 'Gudang Utama') }}">
                    </div>
                </div>
            </div>
            <div class="form-group" style="margin-top: 15px;">
                <label for="notes">Note</label>
                <textarea id="notes" name="notes" style="height: 100px;">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-header">Ordered Items</div>
            
            <div class="item-table-header">
                <div>Product</div>
                <div>Description</div>
                <div>Quantity</div>
                <div>Unit Price</div>
                <div>Subtotal</div>
                <div></div> </div>

            <template x-for="(item, index) in items" :key="index">
                <div class="item-table-row">
                    <div>
                        <select :name="'items[' + index + '][product_id]'" x-model="item.product_id" @change="updatePrice(index)" required>
                            <option value="">Pilih Produk...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->cost_price ?? 0 }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input type="text" :name="'items[' + index + '][description]'" x-model="item.description" placeholder="Deskripsi item">
                    </div>
                    <div>
                        <input type="number" :name="'items[' + index + '][quantity]'" x-model.number="item.quantity" @input="calculateSubtotal(index)" placeholder="Qty">
                    </div>
                    <div>
                        <input type="number" :name="'items[' + index + '][price_unit]'" x-model.number="item.price_unit" @input="calculateSubtotal(index)" placeholder="Harga">
                    </div>
                    <div style="padding: 10px; text-align: right;">
                        <span x-text="formatCurrency(item.subtotal)">Rp 0</span>
                    </div>
                    <div style="text-align: center;">
                        <button type="button" @click="removeRow(index)" class="button-delete-item">&times;</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addNewRow()" class="button-tambah-item" style="margin-top: 10px;">+ Tambah Item</button>

            <div class="grand-total-row">
                <span class="grand-total-label">Grand Total</span>
                <span class="grand-total-value" x-text="formatCurrency(totalAmount)">Rp 0</span>
            </div>
        </div>

        <div class="form-footer-buttons">
            <button type="submit">Simpan RFQ</button>
        </div>
    </form>

    @push('scripts')
    <script>
        function rfqForm() {
            return {
                products: @json($products->mapWithKeys(fn($p) => [$p->id => $p->cost_price ?? 0])),
                items: [
                    { product_id: '', description: '', quantity: 1, price_unit: 0, subtotal: 0, expected_delivery_date: '' }
                ],
                get totalAmount() {
                    return this.items.reduce((total, item) => total + item.subtotal, 0);
                },
                addNewRow() {
                    this.items.push({
                        product_id: '', description: '', quantity: 1, price_unit: 0, subtotal: 0, expected_delivery_date: ''
                    });
                },
                removeRow(index) {
                    this.items.splice(index, 1);
                },
                updatePrice(index) {
                    let productId = this.items[index].product_id;
                    if (productId && this.products[productId]) {
                        this.items[index].price_unit = this.products[productId];
                    }
                    this.calculateSubtotal(index);
                },
                calculateSubtotal(index) {
                    let item = this.items[index];
                    item.subtotal = item.quantity * item.price_unit;
                },
                formatCurrency(amount) {
                    return new Intl.NumberFormat('id-ID', { 
                        style: 'currency', 
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(amount);
                }
            }
        }
    </script>
    @endpush

@endsection