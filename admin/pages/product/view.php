<?php
require_once 'function/product_list.php';

// Lấy ID sản phẩm từ GET
$product_id = $_GET['id'] ?? 0;
$product_id = (int)$product_id;

if ($product_id <= 0) {
    echo "<p>Sản phẩm không hợp lệ</p>";
    exit;
}

// Lấy thông tin sản phẩm
$db->query("SELECT p.*, c.name AS category_name, pi.image_url
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN product_images pi 
        ON pi.product_id = p.product_id AND pi.is_primary = 1
    WHERE p.product_id = :id
    LIMIT 1
");
$db->bind(':id', $product_id);
$product = $db->single();

if (!$product) {
    echo "<p>Không tìm thấy sản phẩm</p>";
    exit;
}
?>

<main>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/fastfood.css">

    <h3>Chi Tiết Sản Phẩm</h3>

    <section class="table-section">
        <div class="table-header d-flex">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <a href="?page=product/list" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="view-container">
            <!-- Ảnh sản phẩm -->
            <div class="view-item view-image">
                <label>Ảnh sản phẩm</label>
                <?php
                $img = !empty($product['image_url']) ? 'assets/dist/img/' . $product['image_url'] : 'assets/dist/img/no-image.png';
                ?>
                <div style="width:150px; height:150px; margin-bottom:10px;">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                        style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                </div>
            </div>
            <!-- Tên sản phẩm -->
            <div class="view-item">
                <label>Tên sản phẩm:</label>
                <p class="value"><?= htmlspecialchars($product['name']) ?></p>
            </div>

            <!-- Slug -->
            <div class="view-item">
                <label>Slug:</label>
                <p class="value"><?= htmlspecialchars($product['slug']) ?></p>
            </div>

            <!-- Danh mục -->
            <div class="view-item">
                <label>Danh mục:</label>
                <p class="value"><?= htmlspecialchars($product['category_name']) ?></p>
            </div>

            <!-- Giá -->
            <div class="view-item">
                <label>Giá:</label>
                <p class="value"><?= number_format($product['price'], 0, ',', '.') ?> VND</p>
            </div>

            <!-- Mô tả -->
            <div class="view-item">
                <label>Mô tả:</label>
                <p class="value"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>

            <!-- Trạng thái -->
            <div class="view-item">
                <label>Trạng thái:</label>
                <p class="value" style="color: <?= $product['is_active'] ? 'green' : 'red' ?>;">
                    <?= $product['is_active'] ? "Còn bán" : "Ngừng bán" ?>
                </p>
            </div>
        </div>
    </section>
</main>