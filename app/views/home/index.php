<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <span class="eyebrow">NEW COLLECTION · 2026</span>
            <h1>MẶC CHẤT RIÊNG.<br><span>SỐNG PHONG CÁCH.</span></h1>
            <p>Khám phá những thiết kế thời trang nam nữ hiện đại, dễ ứng dụng và phù hợp với cá tính của bạn.</p>
            <a href="<?= url('/products') ?>" class="btn btn-dark btn-lg rounded-0 px-4">Khám phá ngay <span aria-hidden="true">→</span></a>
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
                <a class="category-card category-men" href="<?= url('/products?gender=male') ?>">
                    <div><span>COLLECTION 01</span><h3>THỜI TRANG NAM</h3><b>Khám phá →</b></div>
                </a>
            </div>
            <div class="col-md-6">
                <a class="category-card category-women" href="<?= url('/products?gender=female') ?>">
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
    </div>
</section>
