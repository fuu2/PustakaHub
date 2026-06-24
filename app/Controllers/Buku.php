<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    public function index()
    {
        $data['daftar_buku'] = $this->bukuModel->findAll();
        return view('v_buku', $data);
    }

    // 1. FUNGSI SIMPAN (TAMBAH BUKU)
    public function simpan()
    {
        // --- A. VALIDASI ISBN ---
        // Mencegah error duplikat ISBN jika buku sudah ada di database
        $rules = [
            'isbn' => [
                'rules'  => 'required|is_unique[buku.isbn]', // Asumsi nama tabel Anda adalah 'buku'
                'errors' => [
                    'required'  => 'ISBN wajib diisi.',
                    'is_unique' => 'Gagal! Buku dengan ISBN ini sudah terdaftar di sistem.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembali ke form dan bawa pesan error
            return redirect()->back()->withInput()->with('error', $this->validator->getError('isbn'));
        }

        // --- B. LOGIKA UPLOAD COVER ---
        $coverSistem = $this->request->getPost('cover_url'); // Default ambil URL dari input text (misal hasil API)
        $fileCover   = $this->request->getFile('cover_file'); // Ambil file dari input type="file"

        // Cek jika ada file yang diupload dan valid
        if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
            // Generate nama file acak agar tidak bentrok
            $namaGambar = $fileCover->getRandomName();
            
            // Pindahkan file ke folder public/uploads/cover
            $fileCover->move('uploads/cover', $namaGambar);
            
            // Ganti data cover menjadi link gambar lokal
            $coverSistem = base_url('uploads/cover/' . $namaGambar);
        }

        // --- C. SIMPAN DATA ---
        $this->bukuModel->save([
            'isbn'         => $this->request->getPost('isbn'),
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'cover_url'    => $coverSistem // Masukkan hasil proses gambar (bisa URL API atau URL Lokal)
        ]);

        return redirect()->to(base_url('buku'))->with('success', 'Buku berhasil ditambahkan!');
    }

    // 2. FUNGSI UPDATE
    public function update()
    {
        $id_buku = $this->request->getPost('id_buku'); 

        // --- A. VALIDASI ISBN UNTUK UPDATE ---
        // Mengecek agar ISBN unik, tapi mengecualikan ISBN milik buku ini sendiri
        $rules = [
            'isbn' => [
                'rules'  => "required|is_unique[buku.isbn,id_buku,{$id_buku}]", 
                'errors' => [
                    'is_unique' => 'Gagal! ISBN sudah digunakan oleh data buku lain.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('isbn'));
        }

        // --- B. LOGIKA UPLOAD COVER ---
        $coverSistem = $this->request->getPost('cover_url'); // Ini akan berisi URL lama bawaan form edit
        $fileCover   = $this->request->getFile('cover_file');

        // Jika user memilih file gambar baru, timpa URL lamanya
        if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
            $namaGambar = $fileCover->getRandomName();
            $fileCover->move('uploads/cover', $namaGambar);
            $coverSistem = base_url('uploads/cover/' . $namaGambar);
        }

        // --- C. UPDATE DATA ---
        $data = [
            'isbn'         => $this->request->getPost('isbn'),
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'cover_url'    => $coverSistem,
        ];

        $this->bukuModel->update($id_buku, $data);

        return redirect()->to(base_url('buku'))->with('success', 'Data buku berhasil diperbarui!');
    }

    // 3. FUNGSI HAPUS
    public function hapus($id)
    {
        $this->bukuModel->delete($id);
        return redirect()->to(base_url('buku'))->with('success', 'Buku berhasil dihapus!');
    }
}   