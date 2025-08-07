<?php 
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
        $requestsModel = new \App\Models\RequestsModel();  
        $userModel = new \App\Models\UsersModel();

        $data['total_supplier'] = $supplierModel->countAll();

        $data['total_barang'] = $itemModel->countAll();

        $data['total_barang_masuk'] = $incomingModel
            ->selectSum('quantity', 'total_quantity') 
            ->first()['total_quantity']; 

        $data['total_barang_keluar'] = $outgoingModel
            ->selectSum('request_items.quantity', 'total_quantity')  
            ->join('requests', 'requests.id = request_items.request_id')
            ->where('requests.status', 'confirmed') 
            ->first()['total_quantity'];

        $data['total_stok'] = $itemModel->selectSum('current_stock', 'sum_stock')->first()['sum_stock'];

        $data['total_staff'] = $userModel->where('role', 'pegawai')->countAllResults();

        return view('Admin/AdminDashboard', $data);
    }

    public function staffDashboard()
    {
        $requestsModel = new \App\Models\RequestsModel();

        $staffId = session()->get('current_user')['id'];

        $data['pending_requests'] = $requestsModel->where('user_id', $staffId)->where('status', 'pending')->countAllResults();
        $data['approved_requests'] = $requestsModel->where('user_id', $staffId)->where('status', 'confirmed')->countAllResults();
        $data['rejected_requests'] = $requestsModel->where('user_id', $staffId)->where('status', 'rejected')->countAllResults();

        return view('Staff/StaffDashboard', $data);
    }

}
