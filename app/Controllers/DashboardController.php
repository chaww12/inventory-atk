<?php // app/Controllers/DashboardController.php
namespace App\Controllers;

class DashboardController extends BaseController
{
    /**
     * Show admin dashboard
     *
     * @return \CodeIgniter\HTTP\ResponseInterface|string
     */

    public function adminDashboard()
    {
        if (! session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $supplierModel = new \App\Models\SuppliersModel();
        $itemModel = new \App\Models\ItemsModel();
        $incomingModel = new \App\Models\IncomingGoodsModel();
        $outgoingModel = new \App\Models\RequestItemsModel(); 

        $data['total_supplier'] = $supplierModel->countAll();
        $data['total_barang'] = $itemModel->countAll();
        $data['total_barang_masuk'] = $incomingModel->countAll();
        $data['total_barang_keluar'] = $outgoingModel->selectSum('quantity', 'total_quantity')->first()['total_quantity'];
        $data['total_stok'] = $itemModel->selectSum('current_stock', 'sum_stock')->first()['sum_stock'];

        return view('Admin/AdminDashboard', $data);
    }

}
