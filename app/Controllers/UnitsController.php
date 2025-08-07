<?php // app/Controllers/UnitsController.php
namespace App\Controllers;

use App\Models\UnitsModel;

class UnitsController extends BaseController
{
    public function index()
    {
        $model = new UnitsModel();

        $data['units'] = $model->findAll();

        return view('Admin/Unit/index', $data);
    }

    public function create()
    {
        return view('Admin/Unit/TambahUnit');
    }

    public function store()
    {
        $model = new UnitsModel();
        $data = [
            'name' => $this->request->getPost('name')
        ];
        $model->save($data);

        session()->setFlashdata('success', 'Unit berhasil ditambahkan');
        return redirect()->to('/admin/unit');
    }

    public function edit($id)
    {
        $model = new UnitsModel();
        $data['unit'] = $model->find($id);

        if (!$data['unit']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Unit dengan ID $id tidak ditemukan");
        }

        return view('Admin/Unit/EditUnit', $data);
    }

    public function update($id)
    {
        $model = new UnitsModel();
        $data = [
            'name' => $this->request->getPost('name')
        ];
        $model->update($id, $data);

        session()->setFlashdata('success', 'Unit berhasil diperbarui');
        return redirect()->to('/admin/unit');
    }

    public function delete($id)
    {
        $model = new UnitsModel();
        $model->delete($id);

        session()->setFlashdata('success', 'Unit berhasil dihapus');
        return redirect()->to('/admin/unit');
    }
}