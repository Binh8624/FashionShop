<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <span class="eyebrow">NEW COLLECTION · 2026</span>
            <h1>MẶC CHẤT RIÊNG.<br><span>SỐNG PHONG CÁCH.</span></h1>
            <p>Khám phá những thiết kế thời trang nam nữ hiện đại, dễ ứng dụng và phù hợp với cá tính của bạn.</p>
<<<<<<< HEAD
            <a href="<?= url('/products') ?>" class="btn btn-dark btn-lg rounded-0 px-4">Khám phá ngay <span aria-hidden="true">→</span></a>
=======
            <a href="#categories" class="btn btn-dark btn-lg rounded-0 px-4">Khám phá ngay <span aria-hidden="true">→</span></a>
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
        </div>
        <div class="hero-note">FASHION FOR EVERYDAY</div>
    </div>
</section>

<section class="section-space" id="categories">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">CHOOSE YOUR STYLE</span><h2>MUA SẮM THEO PHONG CÁCH</h2></div>
            <p>Những lựa chọn dành riêng cho bạn</p>
        </div>
        <div class="row g-3 category-grid">
            <div class="col-md-6">
<<<<<<< HEAD
                <a class="category-card category-men" href="<?= url('/products?gender=male') ?>">
=======
                <a class="category-card category-men" href="#featured">
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
                    <div><span>COLLECTION 01</span><h3>THỜI TRANG NAM</h3><b>Khám phá →</b></div>
                </a>
            </div>
            <div class="col-md-6">
<<<<<<< HEAD
                <a class="category-card category-women" href="<?= url('/products?gender=female') ?>">
=======
                <a class="category-card category-women" href="#featured">
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
                    <div><span>COLLECTION 02</span><h3>THỜI TRANG NỮ</h3><b>Khám phá →</b></div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="featured-section section-space" id="featured">
    <div class="container text-center">
        <span class="eyebrow">FASHIONSHOP SELECTION</span>
        <h2>BỘ SƯU TẬP NỔI BẬT</h2>
<<<<<<< HEAD
        <p class="text-secondary mx-auto featured-intro">Những sản phẩm mới nhất vừa được cập nhật tại FashionShop.</p>
        <?php if ($products): ?>
            <div class="row g-3 text-start mt-2">
                <?php foreach ($products as $p): partial('product_card', ['p' => $p]); endforeach; ?>
            </div>
            <a href="<?= url('/products') ?>" class="btn btn-outline-dark rounded-0 px-4 mt-4">Xem tất cả sản phẩm</a>
        <?php else: ?>
            <div class="empty-products">
                <div class="empty-icon">✦</div>
                <h3>Chưa có sản phẩm</h3>
                <p class="mb-0">Cửa hàng chưa có sản phẩm nào. Vui lòng quay lại sau.</p>
            </div>
        <?php endif; ?>
=======
        <p class="text-secondary mx-auto featured-intro">Các sản phẩm mới sẽ được cập nhật tại đây. FashionShop hướng đến trải nghiệm mua sắm đơn giản và thuận tiện.</p>
        <div class="empty-products">
            <div class="empty-icon">✦</div>
            <h3>Sẵn sàng cho phong cách mới?</h3>
            <p class="mb-0">Danh sách sản phẩm sẽ hiển thị sau khi hoàn thành chức năng quản lý sản phẩm ở bước tiếp theo.</p>
        </div>
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
    </div>
</section>
