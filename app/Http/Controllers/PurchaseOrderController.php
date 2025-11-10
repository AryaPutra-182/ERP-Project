<?php

namespace App\Http\Controllers;

// Impor semua Model yang kita butuhkan
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Partner;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- WAJIB! Untuk Transaction

class PurchaseOrderController extends Controller
{
    /**
     * Tampilkan daftar semua RFQ.
     */
    public function index()
    {
        // 'with('partner')' akan otomatis mengambil data Pemasok terkait
        $purchaseOrders = PurchaseOrder::with('partner')->latest()->get();

        return view('purchase_orders.index', [
            'purchaseOrders' => $purchaseOrders
        ]);
    }

    /**
     * Tampilkan form untuk membuat RFQ baru.
     */
    public function create()
    {
        // Form ini butuh daftar Pemasok dan Produk untuk dropdown
        $partners = Partner::where('is_vendor', true)->orderBy('name')->get();
        $products = Product::orderBy('name')->get(); // Ambil semua produk & bahan

        return view('purchase_orders.create', [
            'partners' => $partners,
            'products' => $products
        ]);
    }

    /**
     * Simpan RFQ baru ke database (Header & Detail).
     */
   public function store(Request $request)
{
    $request->validate([
        'partner_id' => 'required|exists:partners,id',
        'po_date' => 'nullable|date', // <-- TAMBAHKAN INI
        'items' => 'required|array|min:1',
        // ... (validasi items.* lainnya)
    ]);

    try {
        DB::beginTransaction();

        $purchaseOrder = PurchaseOrder::create([
            'name' => 'RFQ/' . time(), 
            'partner_id' => $request->partner_id,
            'vendor_reference' => $request->vendor_reference, // <-- TAMBAHKAN INI
            'po_date' => $request->po_date,                 // <-- TAMBAHKAN INI
            'currency' => $request->currency,
            'shipping_location' => $request->shipping_location, // <-- TAMBAHKAN INI
            'notes' => $request->notes,
            'status' => 'draft',
        ]);

            $totalAmount = 0;
            $linesData = [];

            // 4. Siapkan data Detail (PurchaseOrderLine)
            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['price_unit'];
                $totalAmount += $subtotal;

                $linesData[] = [
                    'product_id' => $item['product_id'],
                    'description' => $item['description'] ?? '',
                    'quantity' => $item['quantity'],
                    'price_unit' => $item['price_unit'],
                    'price_subtotal' => $subtotal,
                    'expected_delivery_date' => $item['expected_delivery_date'] ?? null,
                ];
            }

            // 5. Simpan semua data Detail sekaligus
            $purchaseOrder->lines()->createMany($linesData);

            // 6. Update total_amount di Header
            $purchaseOrder->update(['total_amount' => $totalAmount]);

            // 7. Jika semua berhasil, commit
            DB::commit();

            return redirect()->route('purchase_orders.index')->with('success', 'RFQ berhasil dibuat.');

        } catch (\Exception $e) {
            // 8. Jika ada error, rollback
            DB::rollBack();
            // Tampilkan error (bisa dibuat lebih bagus nanti)
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal menyimpan RFQ: ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan detail satu RFQ.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        // Eager load relasi (partner, dan lines, dan product di dalam lines)
        $purchaseOrder->load('partner', 'lines.product');

        return view('purchase_orders.show', [
            'po' => $purchaseOrder
        ]);
    }

    /**
     * Tampilkan form untuk mengedit RFQ.
     * (Logika update RFQ bisa kompleks, kita mulai dengan dasarnya)
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('lines'); // Ambil lines yang sudah ada
        $partners = Partner::where('is_vendor', true)->orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('purchase_orders.edit', [
            'po' => $purchaseOrder,
            'partners' => $partners,
            'products' => $products
        ]);
    }

    /**
     * Update RFQ yang ada di database.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        // Validasi (sama seperti store)
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
            'order_deadline' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price_unit' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // 1. Update Header
            $purchaseOrder->update($request->only([
                'partner_id', 'order_deadline', 'notes', 'currency', 'status'
            ]));

            // 2. Hapus semua detail LAMA
            $purchaseOrder->lines()->delete();

            $totalAmount = 0;
            $linesData = [];

            // 3. Buat ulang semua detail BARU
            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['price_unit'];
                $totalAmount += $subtotal;

                $linesData[] = [
                    'product_id' => $item['product_id'],
                    'description' => $item['description'] ?? '',
                    'quantity' => $item['quantity'],
                    'price_unit' => $item['price_unit'],
                    'price_subtotal' => $subtotal,
                    'expected_delivery_date' => $item['expected_delivery_date'] ?? null,
                ];
            }

            // 4. Simpan detail baru
            $purchaseOrder->lines()->createMany($linesData);

            // 5. Update total
            $purchaseOrder->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->route('purchase_orders.show', $purchaseOrder->id)->with('success', 'RFQ berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal memperbarui RFQ: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus RFQ dari database.
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        // Karena kita set 'onDelete('cascade')' di migrasi,
        // saat kita hapus header, semua detail (lines) akan ikut terhapus.
        $purchaseOrder->delete();

        return redirect()->route('purchase_orders.index')->with('success', 'RFQ berhasil dihapus.');
    }

    public function confirm(PurchaseOrder $purchaseOrder)
{
    // 1. Ubah statusnya
    $purchaseOrder->update([
        'status' => 'confirmed'
    ]);

    // (NANTI DI SINI KITA TAMBAHKAN LOGIKA UNTUK MEMICU GUDANG)

    // 2. Kembalikan ke halaman detail dengan pesan sukses
    return redirect()->route('purchase_orders.show', $purchaseOrder->id)
                     ->with('success', 'Order berhasil dikonfirmasi!');
}
public function receive(PurchaseOrder $purchaseOrder)
{
    // 1. Ubah statusnya
    $purchaseOrder->update([
        'status' => 'received'
    ]);

    // 2. (NANTI DI SINI KITA TAMBAHKAN LOGIKA UNTUK MENAMBAH STOK INVENTORY)
    //    Misal: InventoryService::receiveStock($purchaseOrder->lines);

    // 3. Kembalikan ke halaman detail dengan pesan sukses
    return redirect()->route('purchase_orders.show', $purchaseOrder->id)
                     ->with('success', 'Barang telah ditandai sebagai diterima (received)!');
}
public function cancel(PurchaseOrder $purchaseOrder)
{
    // 1. Ubah statusnya menjadi "closed" (sesuai ENUM kita)
    $purchaseOrder->update([
        'status' => 'closed'
    ]);

    // 2. (NANTI DI SINI KITA BISA TAMBAHKAN LOGIKA MEMBATALKAN STOK JIKA PERLU)

    // 3. Kembalikan ke halaman detail dengan pesan sukses
    return redirect()->route('purchase_orders.show', $purchaseOrder->id)
                     ->with('success', 'Order telah dibatalkan (closed).');
}
}