<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Induk semua controller area dosen (tidak punya route sendiri).
 * Menyediakan data dosen yang login dan pembungkus view + redirect.
 */
abstract class DosenBaseController extends BaseController
{
    /** ID dosen yang sedang login. */
    protected function dosenId(): int
    {
        return (int) session()->get('user')['id'];
    }

    /** Render view dengan data dosen ($user) dan menu aktif ($aktif) otomatis. */
    protected function tampil(string $view, array $data, string $aktif): string
    {
        return view($view, $data + [
            'user'  => session()->get('user'),
            'aktif' => $aktif,
        ]);
    }

    /** Kembali ke $url membawa input lama dan daftar pesan error validasi. */
    protected function gagal(string $url, array $errors): RedirectResponse
    {
        return redirect()->to($url)->withInput()->with('errors', array_values($errors));
    }

    /** Ubah string kosong menjadi null (penting untuk kolom UNIQUE seperti email). */
    protected function kosongJadiNull(mixed $nilai): ?string
    {
        $nilai = trim((string) $nilai);

        return $nilai === '' ? null : $nilai;
    }
}
