<?php
require_once 'function/product_edit.php';

// Lấy ID sản phẩm
$product_id = $_GET['id'] ?? 0;
$product_id = (int)$product_id;

if ($product_id <= 0) {
    echo "<p>Sản phẩm không hợp lệ</p>";
    exit;
}

// Lấy thông tin sản phẩm
$db->query("SELECT p.*, c.name AS category_name, pi.image_url AS image
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN product_images pi 
              ON pi.product_id = p.product_id AND pi.is_primary=1
            WHERE p.product_id=:id
            LIMIT 1");
$db->bind(':id', $product_id);
$product = $db->single();

if (!$product) {
    echo "<p>Không tìm thấy sản phẩm</p>";
    exit;
}

// Xử lý POST
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = editProduct($product_id, $_POST, $_FILES['image'] ?? null);
    $msg = $result['msg'];

    // Load lại sản phẩm sau khi cập nhật
    $db->query("SELECT p.*, c.name AS category_name, pi.image_url AS image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_images pi 
                  ON pi.product_id = p.product_id AND pi.is_primary=1
                WHERE p.product_id=:id
                LIMIT 1");
    $db->bind(':id', $product_id);
    $product = $db->single();
}

// Lấy danh sách danh mục
$db->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $db->resultSet();
?>

<main>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/fastfood.css">
    <h3>Chỉnh sửa Sản Phẩm</h3>

    <section class="table-section">
        <div class="table-header d-flex">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <a href="?page=product/list" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="table-container form-container">
            <?php if ($msg): ?>
                <p style="color: <?= $result['success'] ? 'green' : 'red' ?>"><?= htmlspecialchars($msg) ?></p>
            <?php endif; ?>

            <form class="user-form" method="post" enctype="multipart/form-data">
                <div class="form-group avatar-upload">
                    <label>Ảnh sản phẩm</label>
                    <?php $img = !empty($product['image']) ? 'assets/dist/img/' . $product['image'] : '../assets/dist/img/no-image.png'; ?>
                    <div style="width:150px; height:150px;margin-bottom:10px;">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Ảnh sản phẩm"
                            style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                    </div>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Slug (URL thân thiện)</label>
                    <input type="text" name="slug" value="<?= htmlspecialchars($product['slug']) ?>">
                </div>

                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category_id" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['category_id'] ?>"
                                <?= $c['category_id'] == $product['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Giá</label>
                    <input type="number" name="price" value="<?= $product['price'] ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="is_active">
                        <option value="1" <?= $product['is_active'] ? 'selected' : '' ?>>Còn bán</option>
                        <option value="0" <?= !$product['is_active'] ? 'selected' : '' ?>>Ngừng bán</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn-add-product"><i class="fas fa-save"></i> Cập nhật sản
                        phẩm</button>
                </div>
            </form>
        </div>
    </section>
</main>