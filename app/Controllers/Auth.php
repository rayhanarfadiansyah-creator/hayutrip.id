<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('registrasi');
    }

    public function saveRegister()
    {
        $userModel = new UserModel();

        // Cek email sudah ada atau belum
        $cek = $userModel->where('email', $this->request->getPost('email'))->first();

        if ($cek) {
            return redirect()->back()->with('error', 'Email sudah digunakan.');
        }

        $userModel->save([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'no_hp'    => $this->request->getPost('no_hp'),
            'role'     => 'user'
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil.');
    }

    public function login()
    {
        return view('login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah.');
        }

        session()->set([
            'id'       => $user['id'],
            'nama'     => $user['nama'],
            'email'    => $user['email'],
            'role'     => $user['role'],
            'logged_in'=> true
        ]);

        if ($user['role'] == 'admin') {
            return redirect()->to('/admin');
        }

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}