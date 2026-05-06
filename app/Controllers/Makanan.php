<?php

namespace App\Controllers;

use App\Models\MakananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Makanan extends BaseController
{
    private MakananModel $makananModel;
    private string $uploadPath;

    public function __construct()
    {
        helper(['form', 'url']);

        $this->makananModel = new MakananModel();
        $this->uploadPath   = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'makanan';
    }

    public function index(): string
    {
        return view('makanan/index', [
            'title'      => 'Dashboard Admin Menu',
            'activePage' => 'admin',
            'makanan'    => $this->makananModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function menu(): string
    {
        return view('makanan/menu_user', [
            'title'      => 'Menu Untuk User',
            'activePage' => 'menu',
            'makanan'    => $this->makananModel->orderBy('nama_makanan', 'ASC')->findAll(),
            'statistik'  => [
                'total'    => $this->makananModel->countAllResults(),
                'makanan'  => $this->makananModel->where('kategori', 'Makanan')->countAllResults(),
                'minuman'  => $this->makananModel->where('kategori', 'Minuman')->countAllResults(),
                'camilan'  => $this->makananModel->where('kategori', 'Camilan')->countAllResults(),
            ],
        ]);
    }

    public function create(): string
    {
        return view('makanan/form', $this->getFormData(
            'Tambah Makanan',
            'Simpan data menu baru beserta foto thumbnail-nya.',
            site_url('admin/makanan')
        ));
    }

    public function store()
    {
        if (! $this->validate($this->getValidationRules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $foto     = $this->request->getFile('foto');
        $namaFoto = $this->storeUploadedFile($foto);
        $payload  = $this->collectPayload($namaFoto);

        if (! $this->makananModel->insert($payload)) {
            $this->deleteStoredFile($namaFoto);

            return redirect()->back()->withInput()->with('errors', $this->makananModel->errors());
        }

        return redirect()->to(site_url('admin/makanan'))->with('success', 'Data makanan berhasil disimpan.');
    }

    public function edit(int $id): string
    {
        $makanan = $this->findMakananOrFail($id);

        return view('makanan/form', $this->getFormData(
            'Edit Makanan',
            'Perbarui informasi menu dan ganti foto bila diperlukan.',
            site_url('admin/makanan/' . $id),
            $makanan
        ));
    }

    public function update(int $id)
    {
        $makanan = $this->findMakananOrFail($id);

        if (! $this->validate($this->getValidationRules(false))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoBaru     = $this->request->getFile('foto');
        $namaFotoBaru = null;
        $namaFotoAkhir = $makanan['foto'];

        if ($this->hasNewUpload($fotoBaru)) {
            $namaFotoBaru  = $this->storeUploadedFile($fotoBaru);
            $namaFotoAkhir = $namaFotoBaru;
        }

        $payload = $this->collectPayload($namaFotoAkhir);

        if (! $this->makananModel->update($id, $payload)) {
            if ($namaFotoBaru !== null) {
                $this->deleteStoredFile($namaFotoBaru);
            }

            return redirect()->back()->withInput()->with('errors', $this->makananModel->errors());
        }

        if ($namaFotoBaru !== null) {
            $this->deleteStoredFile($makanan['foto']);
        }

        return redirect()->to(site_url('admin/makanan'))->with('success', 'Data makanan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $makanan = $this->findMakananOrFail($id);

        if (! $this->makananModel->delete($id)) {
            return redirect()->to(site_url('admin/makanan'))->with('error', 'Data makanan gagal dihapus.');
        }

        $this->deleteStoredFile($makanan['foto']);

        return redirect()->to(site_url('admin/makanan'))->with('success', 'Data makanan berhasil dihapus.');
    }

    private function getFormData(string $title, string $subtitle, string $formAction, ?array $makanan = null): array
    {
        return [
            'title'      => $title,
            'subtitle'   => $subtitle,
            'formAction' => $formAction,
            'activePage' => 'admin',
            'makanan'    => $makanan,
            'errors'     => session('errors') ?? [],
        ];
    }

    private function getValidationRules(bool $isCreate): array
    {
        $rules = [
            'nama_makanan' => [
                'label' => 'Nama Makanan',
                'rules' => 'required',
            ],
            'deskripsi' => [
                'label' => 'Deskripsi',
                'rules' => 'permit_empty|max_length[1000]',
            ],
            'kategori' => [
                'label' => 'Kategori',
                'rules' => 'required|in_list[Makanan,Minuman,Camilan]',
            ],
            'harga' => [
                'label' => 'Harga',
                'rules' => 'required|numeric',
            ],
        ];

        $foto = $this->request->getFile('foto');

        if ($isCreate || $this->hasNewUpload($foto)) {
            $rules['foto'] = [
                'label' => 'Foto',
                'rules' => 'uploaded[foto]|max_size[foto,2048]|ext_in[foto,jpg,jpeg,png]|mime_in[foto,image/jpg,image/jpeg,image/png]',
            ];
        }

        return $rules;
    }

    private function collectPayload(string $namaFoto): array
    {
        return [
            'nama_makanan' => trim((string) $this->request->getPost('nama_makanan')),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'kategori'     => (string) $this->request->getPost('kategori'),
            'harga'        => (int) $this->request->getPost('harga'),
            'foto'         => $namaFoto,
        ];
    }

    private function storeUploadedFile($foto): string
    {
        if (! is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0775, true);
        }

        $namaFoto = $foto->getRandomName();
        $foto->move($this->uploadPath, $namaFoto);

        return $namaFoto;
    }

    private function deleteStoredFile(?string $namaFoto): void
    {
        if ($namaFoto === null || $namaFoto === '') {
            return;
        }

        $filePath = $this->uploadPath . DIRECTORY_SEPARATOR . $namaFoto;

        if (is_file($filePath)) {
            unlink($filePath);
        }
    }

    private function hasNewUpload($foto): bool
    {
        return $foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE;
    }

    private function findMakananOrFail(int $id): array
    {
        $makanan = $this->makananModel->find($id);

        if ($makanan === null) {
            throw PageNotFoundException::forPageNotFound('Data makanan tidak ditemukan.');
        }

        return $makanan;
    }
}
