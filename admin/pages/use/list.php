<?php
require_once 'function/user_list.php';
?>


<main>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/fastfood.css">

    <h3>Danh sách Khách Hàng</h3>

    <section class="table-section">
        <!-- Header có phần chọn hiển thị -->
        <div class="table-header d-flex">
            <h3>Danh sách người dùng</h3>

            <form method="get" action="" class="btn-show">
                <input type="hidden" name="page" value="use/list">
                <span>Show</span>
                <select name="limit" onchange="this.form.submit()">
                    <?php
                    $options = [5, 10, 20, 50, 'all'];
                    foreach ($options as $opt) {
                        $selected = ($current_limit == $opt) ? 'selected' : '';
                        $display_text = ($opt === 'all') ? 'ALL' : $opt;
                        echo "<option value=\"$opt\" $selected>$display_text</option>";
                    }
                    ?>
                </select>
            </form>
        </div>

        <!-- Bảng danh sách người dùng -->
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>ID</th>
                        <th>Họ và Tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Địa chỉ</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                    <?php foreach ($users as $row_user): ?>
                    <?php
                            $avatar = !empty($row_user['avatar_url'])
                                ? 'assets/dist/img/avatar' . $row_user['avatar_url']
                                : '../assets/dist/img/default-avatar.png';
                            ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar" width="40" height="40"
                                style="border-radius:50%; object-fit:cover;">
                        </td>
                        <td><?= htmlspecialchars($row_user['user_id']) ?></td>
                        <td><?= htmlspecialchars($row_user['full_name']) ?></td>
                        <td><?= htmlspecialchars($row_user['email']) ?></td>
                        <td><?= htmlspecialchars($row_user['role_name'] ?? 'Chưa có') ?></td>
                        <td><?= htmlspecialchars($row_user['address'] ?? 'Chưa có') ?></td>
                        <td class="status">
                            <?php if ($row_user['is_active'] == 1): ?>
                            <span class="status-active">Hoạt động</span>
                            <?php else: ?>
                            <span class="status-locked">Bị khóa</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($row_user['created_at'])) ?></td>
                        <td class="status">
                            <a href="edit.php?id=<?= $row_user['user_id'] ?>" class="btn-edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <a href="delete.php?id=<?= $row_user['user_id'] ?>" class="btn-delete"
                                onclick="return confirm('Bạn có chắc muốn xóa người dùng này không?');">
                                <i class="fas fa-user-minus"></i>
                            </a>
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
            <a href="?page=use/add"><i class="fas fa-users">Thêm Mới</i></a>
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
                        href="index.php?page=use/list&page_num=<?= max(1, $current_page - 1) ?>?&&<?= $current_limit ?>">
                        &laquo;
                    </a>
                </li>
                <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?page=use/list&page_num=<?= $i ?>?&&<?= $current_limit ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= ($current_page == $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link"
                        href="index.php?page=use/list&page_num=<?= min($total_pages, $current_page + 1) ?>?&&<?= $current_limit ?>">
                        &raquo;
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </section>
</main>