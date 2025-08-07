<?php // app/Controllers/IncomingGoodsController.php
namespace App\Controllers;

use App\Models\IncomingGoodsModel;
use App\Models\ItemsModel;
use App\Models\SuppliersModel;

class IncomingGoodsController extends BaseController
{
    public function index()
    {
        $model = new IncomingGoodsModel();
        
        // Ambil data barang masuk beserta relasi terkait
        $barangMasuk = $model
            ->select('incoming_goods.*, items.name as item_name, suppliers.name as supplier_name, users.username as admin_username')
            ->join('items', 'incoming_goods.item_id = items.id')
            ->join('suppliers', 'incoming_goods.supplier_id = suppliers.id')
            ->join('users', 'incoming_goods.admin_id = users.id')
            ->findAll();

        return view('Admin/BarangMasuk/index', [
            'barangMasuk' => $barangMasuk
        ]);
    }

        // Menampilkan form untuk tambah barang masuk
    public function create()
    {
        $itemModel = new ItemsModel();
        $supplierModel = new SuppliersModel();

        $items = $itemModel->findAll();
        $suppliers = $supplierModel->findAll();

        return view('Admin/BarangMasuk/TambahBarangMasuk', [
            'items' => $items,
            'suppliers' => $suppliers
        ]);
    }

    public function store()
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();

        // Validasi input
        if (!$this->validate([
            'item_id' => 'required|is_natural_no_zero',
            'supplier_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data barang yang sedang masuk
        $itemId = $this->request->getPost('item_id');
        $quantity = $this->request->getPost('quantity');

        // Ambil data item berdasarkan `item_id`
        $item = $itemsModel->find($itemId);

        // Jika item tidak ditemukan
        if (!$item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        // Menambahkan jumlah barang yang masuk ke `current_stock`
        $newStock = $item['current_stock'] + $quantity;

        // Update stok item di tabel `items`
        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        // Menyimpan barang masuk ke tabel `incoming_goods`
        $data = [
            'item_id' => $itemId,
            'supplier_id' => $this->request->getPost('supplier_id'),
            'quantity' => $quantity,
            'admin_id' => session()->get('id'), // Menyimpan ID admin yang login
            'date' => date('Y-m-d H:i:s')
        ];

        // Simpan transaksi barang masuk
        $incomingGoodsModel->save($data);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil ditambahkan dan stok diperbarui.');
    }

        public function edit($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();
        $supplierModel = new SuppliersModel();

        // Ambil data barang masuk berdasarkan ID
        $barangMasuk = $incomingGoodsModel->find($id);

        // Jika barang masuk tidak ditemukan
        if (!$barangMasuk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang Masuk tidak ditemukan');
        }

        // Ambil data barang dan supplier untuk dropdown
        $items = $itemsModel->findAll();
        $suppliers = $supplierModel->findAll();

        return view('Admin/BarangMasuk/EditBarangMasuk', [
            'barangMasuk' => $barangMasuk,
            'items' => $items,
            'suppliers' => $suppliers
        ]);
    }

    // Menyimpan perubahan barang masuk
    public function update($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();

        // Validasi input
        if (!$this->validate([
            'item_id' => 'required|is_natural_no_zero',
            'supplier_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data barang masuk yang lama
        $barangMasuk = $incomingGoodsModel->find($id);
        if (!$barangMasuk) {
            return redirect()->to('/admin/barangmasuk')->with('error', 'Barang Masuk tidak ditemukan.');
        }

        // Ambil data item berdasarkan `item_id` yang dipilih
        $itemId = $this->request->getPost('item_id');
        $newQuantity = $this->request->getPost('quantity');
        $item = $itemsModel->find($itemId);

        // Jika item tidak ditemukan
        if (!$item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        // Update stok barang: Kurangi stok lama dan tambah stok baru
        $oldQuantity = $barangMasuk['quantity'];
        $quantityDiff = $newQuantity - $oldQuantity;
        $newStock = $item['current_stock'] + $quantityDiff;

        // Update stok barang di tabel `items`
        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        // Update data barang masuk di tabel `incoming_goods`
        $data = [
            'item_id' => $itemId,
            'supplier_id' => $this->request->getPost('supplier_id'),
            'quantity' => $newQuantity,
            'admin_id' => session()->get('id'), // Admin yang login
            'date' => date('Y-m-d H:i:s')
        ];

        $incomingGoodsModel->update($id, $data);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil diperbarui dan stok diperbarui.');
    }

    // Menghapus barang masuk
    public function delete($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();

        // Ambil data barang masuk berdasarkan ID
        $barangMasuk = $incomingGoodsModel->find($id);

        if (!$barangMasuk) {
            return redirect()->to('/admin/barangmasuk')->with('error', 'Barang Masuk tidak ditemukan.');
        }

        // Ambil item_id dan quantity yang terkait dengan barang masuk
        $itemId = $barangMasuk['item_id'];
        $quantity = $barangMasuk['quantity'];

        // Ambil data item dan kurangi stok berdasarkan quantity barang masuk
        $item = $itemsModel->find($itemId);
        $newStock = $item['current_stock'] - $quantity;

        // Update stok item
        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        // Hapus data barang masuk
        $incomingGoodsModel->delete($id);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil dihapus dan stok diperbarui.');
    }

}