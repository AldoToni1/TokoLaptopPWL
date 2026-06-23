<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;
use App\Services\RajaOngkirService;

class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;
    protected $transactionDetailModel;
    protected $productModel;
    protected $rajaOngkirService;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->cart = service('cart');
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
        $this->productModel = new ProductModel();
        $this->rajaOngkirService = new RajaOngkirService();
    }

    public function index()
    {
        $data = [
            'hlm' => 'Keranjang',
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
        ];

        return view('keranjang', $data);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id' => $this->request->getPost('id'),
            'qty' => 1,
            'price' => $this->request->getPost('harga'),
            'name' => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto')
            ]
        ]);

        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang. 
	    <a href="' . base_url('keranjang') . '">Lihat</a>'
        );

        return redirect()->to(base_url('/'));
    }

    public function cart_edit()
    {
        $i = 1;
        foreach ($this->cart->contents() as $item) {
            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty' => $qty
            ]);
        }

        session()->setFlashdata(
            'success',
            'Keranjang berhasil diperbarui'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Keranjang berhasil dikosongkan'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function checkout()
    {
        if (empty($this->cart->contents())) {
            session()->setFlashdata('success', 'Keranjang kosong. Tambahkan produk terlebih dahulu.');
            return redirect()->to(base_url('keranjang'));
        }

        return view('v_checkout', [
            'hlm' => 'Checkout',
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
        ]);
    }

    public function destinations()
    {
        $keyword = $this->request->getGet('q');

        if (empty($keyword)) {
            return $this->response->setJSON(['results' => []]);
        }

        try {
            $response = $this->rajaOngkirService->getDestination($keyword);
            $results = [];

            foreach ($response['data'] ?? [] as $item) {
                $results[] = [
                    'id' => $item['id'],
                    'text' => $item['label'],
                ];
            }

            return $this->response->setJSON(['results' => $results]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['results' => []]);
        }
    }

    public function cost()
    {
        $destinationId = $this->request->getGet('destination');

        if (empty($destinationId)) {
            return $this->response->setJSON(['data' => []]);
        }

        $weight = 0;
        foreach ($this->cart->contents() as $item) {
            $weight += $item['qty'] * 1000;
        }

        if ($weight < 1000) {
            $weight = 1000;
        }

        try {
            $response = $this->rajaOngkirService->getCost($destinationId, $weight);

            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['data' => []]);
        }
    }

    public function buy()
    {
        if (empty($this->cart->contents())) {
            session()->setFlashdata('success', 'Keranjang kosong.');
            return redirect()->to(base_url('keranjang'));
        }

        $rules = [
            'username' => 'required',
            'alamat' => 'required',
            'kelurahan' => 'required|numeric',
            'layanan' => 'required',
            'ongkir' => 'required|numeric',
            'total_harga' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('success', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $ongkir = (float) $this->request->getPost('ongkir');
        $totalHarga = (float) $this->request->getPost('total_harga');
        $alamat = $this->request->getPost('alamat');

        $db = db_connect();
        $db->transStart();

        $transactionId = $this->transactionModel->insert([
            'username' => $this->request->getPost('username'),
            'total_harga' => $totalHarga,
            'alamat' => $alamat,
            'ongkir' => $ongkir,
            'status' => 0,
        ]);

        foreach ($this->cart->contents() as $item) {
            $product = $this->productModel->find($item['id']);

            if (!$product || $product['jumlah'] < $item['qty']) {
                $db->transRollback();
                session()->setFlashdata('success', 'Stok produk "' . $item['name'] . '" tidak mencukupi.');
                return redirect()->back()->withInput();
            }

            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id' => $item['id'],
                'jumlah' => $item['qty'],
                'diskon' => 0,
                'subtotal_harga' => $item['subtotal'],
            ]);

            $this->productModel->update($item['id'], [
                'jumlah' => $product['jumlah'] - $item['qty'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('success', 'Gagal membuat pesanan. Silakan coba lagi.');
            return redirect()->back()->withInput();
        }

        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Pesanan berhasil dibuat! Total: ' . number_to_currency($totalHarga, 'IDR')
        );

        return redirect()->to(base_url('keranjang'));
    }
    public function history()
{
    $username = session()->get('username'); 
 
    $transactions = $this->transactionModel->where('username', $username)->findAll();
    $transactionIds = array_column($transactions, 'id');

    $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

    $data = [
        'username'      => $username,
        'transactions'  => $transactions,
        'products'      => $products
    ]; 

    return view('v_history', $data);
}
}
