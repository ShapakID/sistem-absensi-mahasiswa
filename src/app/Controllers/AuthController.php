<?php

namespace App\Controllers;

use App\Models\DosenModel;
use CodeIgniter\HTTP\RedirectResponse;

/** Login / logout dosen (satu-satunya pengguna sistem). */
class AuthController extends BaseController
{
    /** GET /login */
    public function index(): RedirectResponse|string
    {
        if (session()->get('logged_in')) {
            return redirect()->to('dosen/dashboard');
        }

        return view('Auth/login');
    }

    /** POST /login */
    public function login(): RedirectResponse
    {
        $nip      = trim((string) $this->request->getPost('nip'));
        $password = (string) $this->request->getPost('password');

        if ($nip === '' || $password === '') {
            return redirect()->to('login')->withInput()->with('error', 'NIP dan kata sandi wajib diisi.');
        }

        $dosen = model(DosenModel::class)->attempt($nip, $password);

        if ($dosen === null) {
            return redirect()->to('login')->withInput()->with('error', 'NIP atau kata sandi salah.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user'      => [
                'id'   => (int) $dosen['id'],
                'nip'  => $dosen['nip'],
                'nama' => $dosen['nama'],
            ],
        ]);

        return redirect()->to('dosen/dashboard');
    }

    /** GET /logout */
    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('login');
    }
}
