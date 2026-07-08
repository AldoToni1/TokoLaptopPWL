<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;

class PembelianController extends BaseController
{
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    private function isAdmin(): bool
    {
        return session()->get('role') === 'admin';
    }

    public function index()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        $transactions = $this->transactionModel->orderBy('id', 'DESC')->findAll();
        $transactionIds = array_column($transactions, 'id');
        $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

        return view('pembelian/index', [
            'hlm'          => 'Pembelian',
            'transactions' => $transactions,
            'products'     => $products,
        ]);
    }

    public function updateStatus($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('/'));
        }

        $transaction = $this->transactionModel->find($id);

        if (!$transaction) {
            return redirect()->to('pembelian')->with('failed', 'Data tidak ditemukan');
        }

        $newStatus = (int) $transaction['status'] === 1 ? 0 : 1;

        $this->transactionModel->update($id, ['status' => $newStatus]);

        return redirect()->to('pembelian')->with('success', 'Status pesanan berhasil diubah');
    }
}
