<?php // app/Controllers/DashboardController.php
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
        // Restrict to admin role
        if (! session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Render the admin dashboard view
        return view('Admin/AdminDashboard');
    }
}
