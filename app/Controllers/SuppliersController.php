<?php // app/Controllers/SuppliersController.php
namespace App\Controllers;

use App\Models\SuppliersModel;

class SuppliersController extends BaseController
{
    public function index()
    {
        $model = new SuppliersModel();
        $data['suppliers'] = $model->findAll(); 

        return view('Admin/Supplier/index', $data);  
    }

    public function create()
    {
        return view('Admin/Supplier/TambahSupplier');
    }

    public function store()
    {
        $model = new SuppliersModel();
        $data = [
            'name'    => $this->request->getPost('name'),
            'code'    => $this->request->getPost('code'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address')
        ];
        $model->save($data);

        session()->setFlashdata('success', 'Supplier berhasil ditambahkan');
        return redirect()->to('/admin/supplier');
    }

    public function edit($id)
    {
        $model = new SuppliersModel();
        $data['supplier'] = $model->find($id);

        if (!$data['supplier']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Supplier dengan ID $id tidak ditemukan");
        }

        return view('Admin/Supplier/EditSupplier', $data);
    }

    public function delete($id)
    {
        $model = new SuppliersModel();
        $model->delete($id);

        session()->setFlashdata('success', 'Supplier berhasil dihapus');
        return redirect()->to('/admin/supplier')->with('success', 'Supplier berhasil dihapus');
    }

    public function update($id)
    {
        $model = new SuppliersModel();
        $data = [
            'name'    => $this->request->getPost('name'),
            'code'    => $this->request->getPost('code'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address')
        ];

        $model->update($id, $data);

        session()->setFlashdata('success', 'Supplier berhasil diperbarui');
        return redirect()->to('/admin/supplier')->with('success', 'Supplier berhasil diperbarui');
    }
    
}