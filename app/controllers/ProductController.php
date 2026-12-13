<?php

class ProductController extends Controller
{
    // Danh sách sản phẩm: tìm kiếm, lọc, sắp xếp, phân trang
    public function index(): void
    {
        $filters = [
            'q' => $this->input('q'),
            'category' => $this->intInput('category'),
            'gender' => $this->input('gender'),
            'min_price' => $this->input('min_price'),
            'max_price' => $this->input('max_price'),
            'size' => $this->intInput('size'),
            'color' => $this->intInput('color'),
            'sort' => $this->input('sort', 'newest'),
        ];
        $page = max(1, $this->intInput('page', 1));

        [$products, $total] = (new ProductModel())->search($filters, $page, PER_PAGE);

        $this->view('products/index', [
            'title' => 'Sản phẩm - FashionShop',
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / PER_PAGE)),
            'filters' => $filters,
            'categories' => (new CategoryModel())->tree(),
            'sizes' => (new SizeModel())->all(),
            'colors' => (new ColorModel())->all(),
        ]);
    }

    // Chi tiết sản phẩm
    public function show(): void
    {
        $products = new ProductModel();
        $product = $products->find($this->intInput('id'));
        if (!$product || $product['status'] === 'inactive') {
            $this->notFound();
        }

        $reviews = new ReviewModel();
        $canReview = false;
        $hasReviewed = false;
        if (Auth::check()) {
            $canReview = $reviews->reviewableOrderItem(Auth::id(), (int) $product['id']) !== null;
            $hasReviewed = $reviews->hasReviewed(Auth::id(), (int) $product['id']);
        }

        $this->view('products/show', [
            'title' => $product['name'] . ' - FashionShop',
            'product' => $product,
            'variants' => (new VariantModel())->forProduct((int) $product['id']),
            'related' => $products->related($product),
            'reviews' => $reviews->approvedForProduct((int) $product['id']),
            'stats' => $reviews->stats((int) $product['id']),
            'canReview' => $canReview,
            'hasReviewed' => $hasReviewed,
        ]);
    }
}
