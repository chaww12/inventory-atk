<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class UsersController extends BaseController
{
    protected $usersModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
    }

    public function index()
    {
        $users = $this->usersModel->findAll(); 

        return view('Admin/User/index', [
            'users' => $users
        ]);
    }

    public function toggleStatus($id)
    {
        $user = $this->usersModel->find($id);
        if ($user) {
            // Toggle status pengguna
            $newStatus = ($user['status'] == 'active') ? 'inactive' : 'active';
            $this->usersModel->update($id, ['status' => $newStatus]);

            return redirect()->to('/admin/users')->with('success', 'Status user berhasil diubah.');
        }

        return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
    }

        public function create()
    {
        return view('Admin/User/TambahUser');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        // Validasi input data
        if (!$this->validate([
            'username' => 'required|min_length[5]|max_length[100]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'status'   => 'required',
        ])) {
            return redirect()->to('/admin/users/create')->withInput()->with('errors', $validation->getErrors());
        }

        // Ambil data inputan dan simpan ke database
        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT), // Enkripsi password
            'role'     => 'Pegawai', // Set role ke pegawai secara otomatis
            'status'   => $this->request->getPost('status'),
        ];

        // Simpan ke database
        $this->usersModel->save($data);

        // Redirect ke daftar user dengan pesan sukses
        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

}
