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
        $this->requestsModel = new RequestsModel();
        $this->requestItemsModel = new RequestItemsModel();
        $this->itemsModel = new ItemsModel();
    }

    public function index()
    {
        $requests = $this->requestsModel
            ->select('requests.*, users.username')  
            ->join('users', 'users.id = requests.user_id', 'left')  
            ->where('requests.status', 'pending')  
            ->findAll();

        foreach ($requests as &$request) {
            $request['items'] = $this->requestItemsModel->getItemsWithDetails($request['id']);
        }

        return view('Admin/Permintaan/index', [
            'requests' => $requests
        ]);
    }

    public function confirm($id)
    {
        $request = $this->requestsModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/permintaan')->with('error', 'Permintaan tidak ditemukan.');
        }

        $requestItems = $this->requestItemsModel->where('request_id', $id)->findAll();

        foreach ($requestItems as $item) {
            $itemData = $this->itemsModel->find($item['item_id']);
            
            if ($itemData['current_stock'] < $item['quantity']) {
                return redirect()->to('/admin/permintaan')->with('error', 'Stok barang tidak mencukupi untuk permintaan ini.');
            }
        }

        $this->requestsModel->update($id, [
            'status' => 'confirmed',
            'confirmed_at' => date('Y-m-d H:i:s') 
        ]);

        foreach ($requestItems as $item) {
            $itemData = $this->itemsModel->find($item['item_id']);
            
            $newStock = $itemData['current_stock'] - $item['quantity'];

            $this->itemsModel->update($item['item_id'], ['current_stock' => $newStock]);
        }

        return redirect()->to('/admin/permintaan')->with('success', 'Permintaan berhasil dikonfirmasi dan stok barang diperbarui.');
    }

    public function reject($id)
    {
        $request = $this->requestsModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/permintaan')->with('error', 'Permintaan tidak ditemukan.');
        }

        $this->requestsModel->update($id, [
            'status' => 'rejected',
            'confirmed_at' => date('Y-m-d H:i:s') 
        ]);

        return redirect()->to('/admin/permintaan')->with('success', 'Permintaan berhasil ditolak.');
    }

    public function staffIndex()
    {
        $sortBy = $this->request->getVar('sortBy') ?? 'request_date';
        $sortOrder = $this->request->getVar('sortOrder') ?? 'asc';

        $requests = $this->requestsModel
            ->select('requests.*, users.username')
            ->join('users', 'users.id = requests.user_id', 'left')
            ->where('requests.user_id', session()->get('current_user')['id'])
            ->orderBy($sortBy, $sortOrder)
            ->findAll();

        foreach ($requests as &$request) {
            $request['items'] = $this->requestItemsModel->getItemsWithDetails($request['id']);
        }

        return view('Staff/Permintaan/index', [
            'requests' => $requests,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        ]);
    }

    public function staffCreate()
    {
        $model = new ItemsModel();
        $data['items'] = $model->findAll(); 

        return view('Staff/Permintaan/TambahPermintaan', $data);
    }

    public function staffStore()
    {
        $requestData = [
            'user_id'     => session()->get('current_user')['id'],
            'request_date'=> date('Y-m-d H:i:s'),
            'status'      => 'Pending', 
            'admin_id'    => null, 
        ];

        $this->requestsModel->save($requestData);  

        $requestId = $this->requestsModel->getInsertID();

        $items = $this->request->getPost('items'); 
        $quantities = $this->request->getPost('quantities'); 

        foreach ($items as $index => $itemId) {
            $this->requestItemsModel->save([
                'request_id' => $requestId,
                'item_id'    => $itemId,
                'quantity'   => $quantities[$index]
            ]);
        }

        return redirect()->to('/staff/permintaan')->with('success', 'Permintaan barang berhasil diajukan.');
    }

    public function staffEdit($id)
    {
        $request = $this->requestsModel->find($id);

        if (!$request || $request['status'] !== 'pending') {
            return redirect()->to('/staff/permintaan')->with('error', 'Permintaan tidak ditemukan atau sudah dikonfirmasi.');
        }

        $itemsModel = new ItemsModel();
        $requestItems = $this->requestItemsModel->where('request_id', $id)->findAll();
        
        $request['items'] = $requestItems;

        $data['items'] = $itemsModel->findAll();
        $data['request'] = $request;

        return view('Staff/Permintaan/EditPermintaan', $data);
    }

    public function staffUpdate($id)
    {
        $request = $this->requestsModel->find($id);

        if (!$request || $request['status'] !== 'pending') {
            return redirect()->to('/staff/permintaan')->with('error', 'Permintaan tidak ditemukan atau sudah dikonfirmasi.');
        }

        $requestData = [
            'request_date' => date('Y-m-d H:i:s'),
            'status' => 'pending',
        ];

        $this->requestsModel->update($id, $requestData);

        $this->requestItemsModel->where('request_id', $id)->delete();

        $items = $this->request->getPost('items');
        $quantities = $this->request->getPost('quantities');

        foreach ($items as $index => $itemId) {
            $this->requestItemsModel->save([
                'request_id' => $id,
                'item_id' => $itemId,
                'quantity' => $quantities[$index]
            ]);
        }

        return redirect()->to('/staff/permintaan')->with('success', 'Permintaan barang berhasil diperbarui.');
    }

    public function report()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $builder = $this->requestsModel
            ->select('requests.*, users.username as user_name')
            ->join('users', 'users.id = requests.user_id', 'left')
            ->where('requests.status', 'confirmed');  // Only show confirmed requests

        // Filter by date range if start and end dates are provided
        if ($startDate && $endDate) {
            $startDateTime = $startDate . ' 00:00:00'; // Start of the day
            $endDateTime = $endDate . ' 23:59:59'; // End of the day

            $builder->where('requests.confirmed_at >=', $startDateTime)
                    ->where('requests.confirmed_at <=', $endDateTime);
        }

        // Get all the requests that match the filter
        $requests = $builder->findAll();

        // Get details of items in each request
        foreach ($requests as &$request) {
            $request['items'] = $this->requestItemsModel->getItemsWithDetails($request['id']);
        }

        return view('Admin/Laporan/LaporanBarangKeluar', [
            'requests' => $requests,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }


}
