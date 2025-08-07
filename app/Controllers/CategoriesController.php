<?php // app/Controllers/CategoriesController.php
namespace App\Controllers;

use App\Models\CategoriesModel;

class CategoriesController extends BaseController
{
    public function index()
    {
        $model = new CategoriesModel();

        $data['categories'] = $model->findAll();

        return view('Admin/Kategori/index', $data);
    }

        public function create()
    {
        return view('Admin/Kategori/TambahKategori');
    }

    public function store()
    {
        $model = new CategoriesModel();
        $data = [
            'name' => $this->request->getPost('name')
        ];
        $model->save($data);

        session()->setFlashdata('success', 'Kategori berhasil ditambahkan');
        return redirect()->to('/admin/kategori');
    }

    public function edit($id)
    {
        $model = new CategoriesModel();
        $data['category'] = $model->find($id);

        if (!$data['category']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kategori dengan ID $id tidak ditemukan");
        }

        return view('Admin/Kategori/EditKategori', $data);
    }

    public function update($id)
    {
        $model = new CategoriesModel();
        $data = [
            'name' => $this->request->getPost('name')
        ];
        $model->update($id, $data);

        session()->setFlashdata('success', 'Kategori berhasil diperbarui');
        return redirect()->to('/admin/kategori');
    }

    public function delete($id)
    {
        $model = new CategoriesModel();
        $model->delete($id);

        session()->setFlashdata('success', 'Kategori berhasil dihapus');
        return redirect()->to('/admin/kategori');
    }
}
