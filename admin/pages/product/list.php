<?php
require_once 'function/product_list.php';
?>

<main>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/fastfood.css">

    <h3>Quản lí sản phẩm</h3>

    <section class="table-section">


        <div class="table-header d-flex">
            <h3>Danh sách sản phẩm</h3>

            <form method="get" class="btn-show">
                <input type="hidden" name="page" value="product/list">
                <span>Show</span>
                <select name="limit" onchange="this.form.submit()">
                    <?php
                    $options = [5, 10, 20, 50, 'all'];
                    foreach ($options as $opt) {
                        $selected = ($current_limit == $opt) ? 'selected' : '';
                        $txt = ($opt === 'all') ? 'ALL' : $opt;
                        echo "<option value=\"$opt\" $selected>$txt</option>";
                    }
                    ?>
                </select>
            </form>
        </div>


        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>ID</th> <!-- product_id -->
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                            <?php
                            $img = !empty($p['image_url'])
                                ? 'assets/dist/img/' . $p['image_url']
                                : 'assets/dist/img/no-image.png';
                            ?>
                            <tr>
                                <td>
                                    <img src="<?= htmlspecialchars($img) ?>" width="50" height="50"
                                        style="border-radius:8px; object-fit:cover;">
                                </td>

                                <td><?= htmlspecialchars($p['product_id']) ?></td>
                                <td><?= htmlspecialchars($p['product_name']) ?></td>
                                <td><?= htmlspecialchars($p['category_name'] ?? 'Chưa phân loại') ?></td>
                                <td><?= number_format($p['price']) ?> đ</td>
                                <td><?= htmlspecialchars($p['quantity'] ?? 0) ?></td>
                                <td class="status">
                                    <?php if ($p['is_active'] == 1): ?>
                                        <span class="status-active">Còn bán</span>
                                    <?php else: ?>
                                        <span class="status-locked">Ngừng bán</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>

                                <td class="status">
                                    <a href="index.php?page=product/edit&id=<?= $p['product_id'] ?>" class="btn-edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="index.php?page=product/delete&id=<?= $p['product_id'] ?>" class="btn-delete"
                                        onclick="return confirm('Xóa sản phẩm này?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                    <a href="index.php?page=product/view&id=<?= $p['product_id'] ?>" class="btn-view">Xem
                                        chi tiết</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align:center;">Đang cập nhật.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="btn-add">
            <a href="?page=product/add"><i class="fas fa-plus">Thêm mới</i></a>
        </div>
        <!-- Phân trang -->
        <?php
        $max_pages_to_show = 3;

        if ($current_limit !== 'all' && $total_pages > 1):
            $start_page = max(1, $current_page - floor($max_pages_to_show / 2));
            $end_page = min($total_pages, $start_page + $max_pages_to_show - 1);
            if ($end_page - $start_page + 1 < $max_pages_to_show) {
                $start_page = max(1, $end_page - $max_pages_to_show + 1);
            }
        ?>
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item <?= ($current_page == 1) ? 'disabled' : '' ?>">
                        <a class="page-link"
                            href="index.php?page=product/list&page_num=<?= max(1, $current_page - 1) ?>?&&<? $current_limit ?>">
                            &laquo;
                        </a>
                    </li>

                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=product/list&page_num=<?= $i ?>?&&<?= $current_limit ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($current_page == $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link"
                            href="index.php?page=product/list&page_num=<?= min($total_pages, $current_page + 1) ?>?&&<?= $current_limit ?>">
                            &raquo;
                        </a>
                    </li>

                </ul>
            </nav>

        <?php endif; ?>
    </section>
</main>