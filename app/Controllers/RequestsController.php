<?php // app/Controllers/RequestsController.php
namespace App\Controllers;

use App\Models\RequestsModel;
use App\Models\RequestItemsModel;
use App\Models\ItemsModel;

class RequestsController extends BaseController
{

    protected $requestsModel;
    protected $requestItemsModel;
    protected $itemsModel;

    public function __construct()
    {
        // Menginisialisasi model yang diperlukan
        $this->requestsModel = new RequestsModel();
        $this->requestItemsModel = new RequestItemsModel();
        $this->itemsModel = new ItemsModel();
    }

    // Menampilkan semua permintaan barang yang belum dikonfirmasi
    public function index()
    {
        // Mengambil permintaan yang statusnya 'pending' (belum dikonfirmasi)
        $requests = $this->requestsModel
            ->where('status', 'pending')  // Hanya permintaan yang belum dikonfirmasi
            ->findAll();

        return view('Admin/Permintaan/index', [
            'requests' => $requests
        ]);
    }

    // Mengonfirmasi permintaan barang
    public function confirm($id)
    {
        // Ambil data permintaan berdasarkan ID
        $request = $this->requestsModel->find($id);

        // Jika permintaan tidak ditemukan
        if (!$request) {
            return redirect()->to('/admin/permintaan')->with('error', 'Permintaan tidak ditemukan.');
        }

        // Perbarui status permintaan menjadi 'confirmed' dan simpan waktu konfirmasi
        $this->requestsModel->update($id, [
            'status' => 'confirmed',
            'confirmed_at' => date('Y-m-d H:i:s')  // Waktu konfirmasi
        ]);

        // Mengambil barang yang diminta dari tabel request_items
        $requestItems = $this->requestItemsModel->where('request_id', $id)->findAll();

        // Proses pengurangan stok barang
        foreach ($requestItems as $item) {
            // Ambil data barang berdasarkan item_id
            $itemData = $this->itemsModel->find($item['item_id']);
            
            // Kurangi stok barang sesuai dengan permintaan
            $newStock = $itemData['current_stock'] - $item['quantity'];

            // Update stok barang
            $this->itemsModel->update($item['item_id'], ['current_stock' => $newStock]);
        }

        return redirect()->to('/admin/permintaan')->with('success', 'Permintaan berhasil dikonfirmasi dan stok barang diperbarui.');
    }
}
