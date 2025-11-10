<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- Impor Storage untuk upload file

class ProductController extends Controller
{
   public function index(Request $request) // <-- Tambahkan 'Request $request'
{
    // 1. Ambil 'type' dari URL (?type=product atau ?type=material)
    $type = $request->query('type');

    // 2. Mulai query
    $query = Product::latest();

    // 3. Terapkan filter berdasarkan 'type'
    if ($type === 'product') {
        $query->where('is_material', false);
        $title = 'Daftar Produk';
    } elseif ($type === 'material') {
        $query->where('is_material', true);
        $title = 'Daftar Bahan';
    } else {
        // Jika tidak ada filter, tampilkan semua
        $title = 'Daftar Semua Produk & Bahan';
    }

    // 4. Eksekusi query
    $products = $query->get();

    // 5. Kirim data 'products' DAN 'title' baru ke view
    return view('products.index', [
        'products' => $products,
        'title' => $title // <-- Kirim title dinamis ke view
    ]);
}
    public function show(Product $product)
{
    // Laravel otomatis mencari Produk berdasarkan ID di URL ($product)
    // Kita tinggal mengirimkannya ke view
    return view('products.show', [
        'product' => $product
    ]);
}
    public function create(Request $request)
    {
        // $type akan berisi 'product' atau 'material' dari URL (?type=...)
        $type = $request->query('type', 'product'); // Default: 'product'
        return view('products.create', compact('type'));
    }

   public function store(Request $request)
{
    $type = $request->query('type', 'product'); 

    $rules = [
        'name' => 'required|string|min:3',
        'product_type' => 'nullable|array', // <-- Validasi sebagai array
        'cost_price' => 'required|numeric|min:0',
        'notes' => 'nullable|string',
        'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'kategori' => 'nullable|string|max:100', // <-- Validasi baru
        'referensi' => 'nullable|string|max:100', // <-- Validasi baru
    ];

    if ($type === 'product') {
        $rules['list_price'] = 'required|numeric|min:0';
    }

    $request->validate($rules);

    $data = $request->except('image_file'); 
    $data['is_material'] = ($type === 'material');

    // Atur product_type menjadi array kosong jika tidak ada yang dicek
    $data['product_type'] = $request->input('product_type', []);

    if ($request->hasFile('image_file')) {
        $imagePath = $request->file('image_file')->store('product_images', 'public');
        $data['image_url'] = Storage::url($imagePath); 
    }

    Product::create($data);

    return redirect()->back()->with('success', ($type === 'material' ? 'Bahan' : 'Produk') . ' berhasil disimpan!');
}

public function edit(Product $product)
{
    // Kita kirim data produk yang ada ke view 'edit'
    return view('products.edit', [
        'product' => $product
    ]);
}

/**
 * Simpan data yang sudah di-update ke database.
 * (Dipanggil oleh PATCH /products/{id})
 */
public function update(Request $request, Product $product)
{
    // Validasi (mirip dengan store, tapi 'name' bisa unik)
    $rules = [
        'name' => 'required|string|min:3',
        'product_type' => 'nullable|array',
        'cost_price' => 'required|numeric|min:0',
        'kategori' => 'nullable|string|max:100',
        'referensi' => 'nullable|string|max:100',
        'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];

    if (!$product->is_material) { // Jika ini produk
        $rules['list_price'] = 'required|numeric|min:0';
    }

    $request->validate($rules);

    // Ambil semua data kecuali file
    $data = $request->except('image_file');
    $data['product_type'] = $request->input('product_type', []);

    // Proses update gambar JIKA ada gambar baru
    if ($request->hasFile('image_file')) {
        // Hapus gambar lama (jika ada)
        if ($product->image_url) {
            // Ubah /storage/product_images/... menjadi product_images/...
            $oldPath = str_replace('/storage/', '', parse_url($product->image_url, PHP_URL_PATH));
            Storage::disk('public')->delete($oldPath);
        }

        // Simpan gambar baru
        $imagePath = $request->file('image_file')->store('product_images', 'public');
        $data['image_url'] = Storage::url($imagePath);
    }

    // Update data di database
    $product->update($data);

    // Kembalikan ke halaman detail dengan pesan sukses
    return redirect()->route('products.show', $product->id)->with('success', 'Produk berhasil diperbarui!');
}

/**
 * Hapus produk dari database.
 * (Dipanggil oleh DELETE /products/{id})
 */
public function destroy(Product $product)
{
    // Hapus gambar dari storage (jika ada)
    if ($product->image_url) {
        $oldPath = str_replace('/storage/', '', parse_url($product->image_url, PHP_URL_PATH));
        Storage::disk('public')->delete($oldPath);
    }

    // Hapus data dari database
    $product->delete();

    // Kembalikan ke halaman daftar (index) dengan pesan sukses
    return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
}
}