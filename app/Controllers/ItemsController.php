<?php // app/Controllers/ItemsController.php
namespace App\Controllers;

use App\Models\ItemsModel;

class ItemsController extends BaseController
{
    public function index()
    {
        $model = new ItemsModel();
        $data['items'] = $model->findAll();

        return view('Admin/Barang/index', $data);
    }

    public function create()
    {
        return view('Admin/Barang/TambahBarang');
    }

    public function store()
    {
        $model = new ItemsModel();
        $data = [
            'name'         => $this->request->getPost('name'),
            'unit_id'      => $this->request->getPost('unit_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'current_stock'=> $this->request->getPost('current_stock')
        ];

        $model->save($data);

        session()->setFlashdata('success', 'Barang berhasil ditambahkan');
        
        return redirect()->to('/admin/barang');
    }

}