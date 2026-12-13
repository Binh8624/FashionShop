<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title' => 'FashionShop - Thời trang dành cho bạn',
<<<<<<< HEAD
            'products' => (new ProductModel())->latest(8),
=======
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
        ]);
    }
}
