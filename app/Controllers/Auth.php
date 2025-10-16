<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'role'     => $this->request->getPost('role') ?? 'student'
            ];

            if ($this->userModel->insert($data)) {
                return redirect()->to('/login')->with('success', 'Registration successful!');
            } else {
                return redirect()->back()->with('errors', $this->userModel->errors());
            }
        }

        return view('auth/register');
    }

    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $this->userModel->where('username', $username)->first();

            if ($user && password_verify($password, $user['password'])) {
                $this->session->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'isLoggedIn' => true
                ]);
                
                // Role-based redirection
                switch ($user['role']) {
                    case 'admin':
                        return redirect()->to('/admin/dashboard');
                    case 'teacher':
                        return redirect()->to('/teacher/dashboard');
                    case 'student':
                    default:
                        return redirect()->to('/announcements');
                }
            } else {
                return redirect()->back()->with('error', 'Invalid credentials');
            }
        }

        return view('auth/login');
    }

    public function dashboard()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = $this->session->get('role');
        $data = [
            'user' => [
                'username' => $this->session->get('username'),
                'role' => $role
            ]
        ];

        // Role-specific data
        switch ($role) {
            case 'admin':
                $data['users_count'] = $this->userModel->countAll();
                $data['recent_users'] = $this->userModel->orderBy('created_at', 'DESC')->limit(5)->findAll();
                break;
            case 'teacher':
                $data['students_count'] = $this->userModel->where('role', 'student')->countAllResults();
                break;
            case 'student':
                $data['courses_count'] = 5; // Mock data
                break;
        }

        return view('auth/dashboard', $data);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }
}