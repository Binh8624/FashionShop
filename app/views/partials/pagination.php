<?php
// Phân trang. Cần $page, $pages, $base (đường dẫn, ví dụ '/products')
if ($pages > 1): ?>
<nav aria-label="Phân trang" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= url($base . '?' . query_with(['page' => $i])) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
