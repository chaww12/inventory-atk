<?php 
namespace App\Controllers;

use App\Models\IncomingGoodsModel;
use App\Models\ItemsModel;
use App\Models\SuppliersModel;

class IncomingGoodsController extends BaseController
{

    protected $incomingGoodsModel;

    public function __construct()
    {
        $this->incomingGoodsModel = new IncomingGoodsModel();
    }

    public function index()
    {
        $model = new IncomingGoodsModel();
        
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

        if (!$this->validate([
            'item_id' => 'required|is_natural_no_zero',
            'supplier_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $itemId = $this->request->getPost('item_id');
        $quantity = $this->request->getPost('quantity');

        $item = $itemsModel->find($itemId);

        if (!$item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        $newStock = $item['current_stock'] + $quantity;

        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        $data = [
            'item_id' => $itemId,
            'supplier_id' => $this->request->getPost('supplier_id'),
            'quantity' => $quantity,
            'admin_id' => session()->get('id'), 
            'date' => date('Y-m-d H:i:s')
        ];

        $incomingGoodsModel->save($data);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil ditambahkan dan stok diperbarui.');
    }

        public function edit($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();
        $supplierModel = new SuppliersModel();

        $barangMasuk = $incomingGoodsModel->find($id);

        if (!$barangMasuk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang Masuk tidak ditemukan');
        }

        $items = $itemsModel->findAll();
        $suppliers = $supplierModel->findAll();

        return view('Admin/BarangMasuk/EditBarangMasuk', [
            'barangMasuk' => $barangMasuk,
            'items' => $items,
            'suppliers' => $suppliers
        ]);
    }

    public function update($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();

        if (!$this->validate([
            'item_id' => 'required|is_natural_no_zero',
            'supplier_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $barangMasuk = $incomingGoodsModel->find($id);
        if (!$barangMasuk) {
            return redirect()->to('/admin/barangmasuk')->with('error', 'Barang Masuk tidak ditemukan.');
        }

        $itemId = $this->request->getPost('item_id');
        $newQuantity = $this->request->getPost('quantity');
        $item = $itemsModel->find($itemId);

        if (!$item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        $oldQuantity = $barangMasuk['quantity'];
        $quantityDiff = $newQuantity - $oldQuantity;
        $newStock = $item['current_stock'] + $quantityDiff;

        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        $data = [
            'item_id' => $itemId,
            'supplier_id' => $this->request->getPost('supplier_id'),
            'quantity' => $newQuantity,
            'admin_id' => session()->get('id'), 
            'date' => date('Y-m-d H:i:s')
        ];

        $incomingGoodsModel->update($id, $data);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil diperbarui dan stok diperbarui.');
    }

    public function delete($id)
    {
        $incomingGoodsModel = new IncomingGoodsModel();
        $itemsModel = new ItemsModel();

        $barangMasuk = $incomingGoodsModel->find($id);

        if (!$barangMasuk) {
            return redirect()->to('/admin/barangmasuk')->with('error', 'Barang Masuk tidak ditemukan.');
        }

        $itemId = $barangMasuk['item_id'];
        $quantity = $barangMasuk['quantity'];

        $item = $itemsModel->find($itemId);
        $newStock = $item['current_stock'] - $quantity;

        $itemsModel->update($itemId, ['current_stock' => $newStock]);

        $incomingGoodsModel->delete($id);

        return redirect()->to('/admin/barangmasuk')->with('success', 'Barang Masuk berhasil dihapus dan stok diperbarui.');
    }

    public function report()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $this->incomingGoodsModel
            ->select('incoming_goods.*, items.name as item_name, suppliers.name as supplier_name')
            ->join('items', 'items.id = incoming_goods.item_id')
            ->join('suppliers', 'suppliers.id = incoming_goods.supplier_id');

        if ($startDate && $endDate) {
            $startDateTime = $startDate . ' 00:00:00'; 
            $endDateTime = $endDate . ' 23:59:59'; 

            $builder->where('incoming_goods.date >=', $startDateTime)
                    ->where('incoming_goods.date <=', $endDateTime);
        }

        $data['incoming_goods'] = $builder->get()->getResultArray();

        return view('Admin/Laporan/LaporanBarangMasuk', $data);
    }

}