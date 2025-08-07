<?php 
namespace App\Controllers;

use App\Models\ItemsModel;
use App\Models\UnitsModel;
use App\Models\CategoriesModel;

class ItemsController extends BaseController
{
    public function index()
    {
        $model = new ItemsModel();
        $data['items'] = $model->getItemsWithDetails(); 

        return view('Admin/Barang/index', $data);
    }

    public function create()
    {
        $unitModel = new UnitsModel();
        $categoryModel = new CategoriesModel();

        $data['units'] = $unitModel->findAll();
        $data['categories'] = $categoryModel->findAll();

        return view('Admin/Barang/TambahBarang', $data);
    }

    public function store()
    {
        $model = new ItemsModel();
        $data = [
            'name'         => $this->request->getPost('name'),
            'unit_id'      => $this->request->getPost('unit_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'current_stock'=> 0 
        ];
        $model->save($data);

        session()->setFlashdata('success', 'Barang berhasil ditambahkan');
        return redirect()->to('/admin/barang');
    }

    public function edit($id)
    {
        $model = new ItemsModel();
        $unitModel = new UnitsModel();
        $categoryModel = new CategoriesModel();

        $data['item'] = $model->find($id);

        if (!$data['item']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Barang dengan ID $id tidak ditemukan");
        }

        $data['units'] = $unitModel->findAll();
        $data['categories'] = $categoryModel->findAll();

        return view('Admin/Barang/EditBarang', $data);
    }

    public function update($id)
    {
        $model = new ItemsModel();

        $data = [
            'name'         => $this->request->getPost('name'),
            'unit_id'      => $this->request->getPost('unit_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'current_stock'=> $this->request->getPost('current_stock')
        ];
        $model->update($id, $data);

        session()->setFlashdata('success', 'Barang berhasil diperbarui');
        
        return redirect()->to('/admin/barang');
    }

    public function delete($id)
    {
        $model = new ItemsModel();
        $model->delete($id);

        session()->setFlashdata('success', 'Barang berhasil dihapus');
        return redirect()->to('/admin/barang');
    }

    public function staffIndex()
    {
        $model = new ItemsModel();
        $data['items'] = $model->getItemsWithDetails();

        return view('Staff/ItemList', $data); 
    }

}