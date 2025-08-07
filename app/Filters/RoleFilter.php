<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Before filter checks user session and role
     *
     * @param RequestInterface $request
     * @param array|null       $arguments  Roles allowed (e.g. ['admin'])
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Not logged in → redirect to login
        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // If role argument provided and user role not in allowed list → redirect
        if ($arguments && ! in_array($session->get('role'), $arguments)) {
            return redirect()->to('/login');
        }
    }

    /**
     * After filter does nothing
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no action needed
    }
}
