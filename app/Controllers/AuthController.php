<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (is_logged_in()) {
            return redirect()->to('/');
        }

        $next = $this->request->getGet('next') ?: $this->request->getPost('next') ?: '/';

        if ($this->request->is('post')) {
            $username = trim((string) $this->request->getPost('username'));
            $password = (string) $this->request->getPost('password');

            $user = (new UserModel())->where('username', $username)->first();

            if (! $user || ! (bool) $user['is_active'] || ! password_verify($password, $user['password_hash'])) {
                return view('auth/login', [
                    'error' => 'Usuario o contraseña inválidos.',
                    'next'  => $next,
                ]);
            }

            $this->session->set('user_id', (int) $user['id']);
            return redirect()->to($next ?: '/');
        }

        return view('auth/login', ['next' => $next]);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }
}


