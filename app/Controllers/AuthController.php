<?php 
namespace App\Controllers;

use App\Models\UsersModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('Auth/Login');
    }

    public function login()
    {
        helper(['form']);
        $session = session(); 
        $model = new UsersModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            
            $currentUserData = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'status' => $user['status'],
                'isLoggedIn' => true
            ];

            $session->set('current_user', $currentUserData); 

            $session->set([
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'status' => $user['status'],
                'isLoggedIn' => true
            ]);

            return redirect()->to($user['role'] === 'admin' ? 'admin/dashboard' : 'staff/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah.');
    }

        public function register()
    {
        return view('Auth/Register');
    }

    public function store()
    {
        helper(['form', 'url']);
        $session = session();
        $model = new UsersModel();

        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => [
                'rules' => 'required|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username harus diisi.',
                    'is_unique' => 'Username sudah terdaftar.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password harus diisi.',
                    'min_length' => 'Password harus terdiri dari minimal 6 karakter.'
                ]
            ],
            'confirm_password' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password harus diisi.',
                    'matches' => 'Password dan konfirmasi password tidak cocok.'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'pegawai',  
            'status' => 'inactive',  
        ];

        $model->save($data);

        $session->setFlashdata('success', 'Registrasi berhasil. Silahkan tunggu Admin untuk aktivasi akun.');

        return redirect()->to('/');
    }

    /**
     * Logout user
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}