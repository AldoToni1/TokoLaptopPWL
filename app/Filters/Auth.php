<?php

namespace App\Filters;

use App\Models\DiscountModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $discountModel = new DiscountModel();
        $diskonHariIni = $discountModel->getTodayDiscount();

        session()->set('diskon', $diskonHariIni ? (float) $diskonHariIni['nominal'] : 0);

        return null;
    }

    //--------------------------------------------------------------------

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}