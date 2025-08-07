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
                'isLoggedIn' => true
            ];

            $session->set('current_user', $currentUserData); 

            $session->set([
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'isLoggedIn' => true
            ]);

            return redirect()->to($user['role'] === 'admin' ? '/adminDashboard' : '/staffDashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah.');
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