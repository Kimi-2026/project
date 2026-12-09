<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/contacts');
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // Kredensial latihan mudah (boleh disambung ke jadual users kemudian)
        if ($username === 'admin' && $password === 'admin123') {
            session()->regenerate();
            session()->set([
                'isLoggedIn' => true,
                'username'   => $username,
            ]);

            save_audit_log('LOGIN', 'Auth', [
                'username' => $username,
            ]);

            return redirect()->to('/contacts')->with('message', 'Log masuk berjaya.');
        }

        return redirect()->back()->withInput()->with('error', 'Nama pengguna atau kata laluan salah.');
    }

    public function logout()
    {
        if (session()->get('isLoggedIn')) {
            save_audit_log('LOGOUT', 'Auth', [
                'username' => session()->get('username') ?? 'admin',
                'status'   => 'user logged out',
            ]);
        }

        session()->destroy();

        return redirect()->to('/login')->with('message', 'Anda telah log keluar.');
    }
}