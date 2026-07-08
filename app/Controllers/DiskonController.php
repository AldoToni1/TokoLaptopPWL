<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DiscountModel;

class DiskonController extends BaseController
{
    protected $discountModel;

    public function __construct()
    {
        helper('form');
        $this->discountModel = new DiscountModel();
    }

    private function isAdmin()
    {
        return session()->get('role') === 'admin';
    }

    public function index()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        return view('diskon/index', [
            'hlm'      => 'Diskon',
            'discounts' => $this->discountModel->orderBy('tanggal', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        $rules = [
            'tanggal' => 'required|valid_date[Y-m-d]|is_unique[discount.tanggal]',
            'nominal' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('failed', $this->validator->listErrors());
        }

        $this->discountModel->insert([
            'tanggal' => $this->request->getPost('tanggal'),
            'nominal' => $this->request->getPost('nominal'),
        ]);

        return redirect()->to('diskon')->with('success', 'Data Berhasil Ditambah');
    }

    public function edit($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        if (!$this->discountModel->find($id)) {
            return redirect()->to('diskon')->with('failed', 'Data tidak ditemukan');
        }

        $rules = [
            'nominal' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('failed', $this->validator->listErrors());
        }

        $this->discountModel->update($id, [
            'nominal' => $this->request->getPost('nominal'),
        ]);

        return redirect()->to('diskon')->with('success', 'Data Berhasil Diubah');
    }

    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        $this->discountModel->delete($id);

        return redirect()->to('diskon')->with('success', 'Data Berhasil Dihapus');
    }
}
