<?php
 
namespace App\Filters;
 
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
 
/**
 * Hanya dosen yang punya akun, jadi cukup memeriksa sudah login atau belum.
 * Pemakaian di route: 'filter' => 'auth'
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
 
        if (! $session->get('logged_in')) {
            return redirect()->to('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }
 
        // Session dari versi lama (tanpa 'nip') dianggap kedaluwarsa: paksa login ulang.
        if (! isset($session->get('user')['nip'])) {
            $session->destroy();
 
            return redirect()->to('login')->with('error', 'Sesi lama tidak berlaku, silakan masuk kembali.');
        }
 
        return null;
    }
 
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}