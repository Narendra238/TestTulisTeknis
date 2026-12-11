<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Aset;

class AsetController extends BaseController
{
    protected $asetModel;

    public function __construct()
    {
        $this->asetModel = new Aset();
    }

    // READ: tampilkan semua data aset
    public function index()
    {
        $data = [
            'title' => 'Daftar Aset',
            'aset'  => $this->asetModel->findAll(),
        ];

        return view('aset/index', $data);
    }

    // CREATE (Form): tampilkan halaman tambah aset
    public function create()
    {
        return view('aset/create', ['title' => 'Tambah Aset']);
    }

    // CREATE (Proses): simpan data ke database
    public function store()
    {
        $rules = [
            'kode_aset' => 'required|max_length[50]',
            'nama_aset' => 'required|max_length[100]',
            'lokasi'    => 'required|max_length[100]',
            'kondisi'   => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->asetModel->save([
            'kode_aset'  => $this->request->getPost('kode_aset'),
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/aset')->with('pesan', 'Data aset berhasil ditambahkan.');
    }

    // UPDATE (Form): tampilkan data yang akan diedit
    public function edit($id)
    {
        $item = $this->asetModel->find($id);

        if (! $item) {
            return redirect()->to('/aset')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Aset',
            'item'  => $item,
        ];

        return view('aset/edit', $data);
    }

    // UPDATE (Proses): simpan perubahan data
    public function update($id)
    {
        $rules = [
            'kode_aset' => 'required|max_length[50]',
            'nama_aset' => 'required|max_length[100]',
            'lokasi'    => 'required|max_length[100]',
            'kondisi'   => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->asetModel->update($id, [
            'kode_aset'  => $this->request->getPost('kode_aset'),
            'nama_aset'  => $this->request->getPost('nama_aset'),
            'lokasi'     => $this->request->getPost('lokasi'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/aset')->with('pesan', 'Data aset berhasil diubah.');
    }

    // DELETE: hapus data berdasarkan id
    public function delete($id)
    {
        $this->asetModel->delete($id);

        return redirect()->to('/aset')->with('pesan', 'Data aset berhasil dihapus.');
    }
}