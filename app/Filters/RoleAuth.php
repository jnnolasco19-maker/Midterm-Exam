<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $role = $session->get('role');
        $uri = $request->getUri()->getPath();
        
        // Check role-based access
        if (strpos($uri, '/admin') === 0 && $role !== 'admin') {
            return redirect()->to('/announcements')->with('error', 'Access Denied: Insufficient Permissions');
        }
        
        if (strpos($uri, '/teacher') === 0 && $role !== 'teacher') {
            return redirect()->to('/announcements')->with('error', 'Access Denied: Insufficient Permissions');
        }
        
        if (strpos($uri, '/student') === 0 && $role !== 'student') {
            return redirect()->to('/announcements')->with('error', 'Access Denied: Insufficient Permissions');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}