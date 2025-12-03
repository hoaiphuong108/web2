<?php
require_once 'function/user_add.php';
$db = new Database();
$errors  = $errors ?? [];
$success = $success ?? false;
?>
<main>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/fastfood.css">
    <h3>Thêm Người Dùng Mới</h3>
    <section class="table-section">
        <div class="table-header d-flex">
            <h3>Thông tin người dùng</h3>
            <a href="?page=use/list" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
        <div class="table-container form-container">

            <!-- Hiển thị lỗi / thông báo thành công -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
                </div>
            <?php elseif ($success): ?>
                <div class="alert alert-success">
                    Thêm người dùng thành công!
                </div>
            <?php endif; ?>

            <form class="user-form-use" method="post" action="">
                <!-- Họ và tên -->
                <div class="form-group-user">
                    <label>Họ và Tên</label>
                    <input type="text" name="full_name" placeholder="Họ và tên"
                        value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                </div>

                <!-- Email -->
                <div class="form-group-email">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="@fastfood.vn"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <!-- Mật khẩu -->
                <div class="form-group-password">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" placeholder="Mật khẩu" required>
                </div>



                <!-- Vai trò -->
                <div class="form-group-roles">
                    <label>Vai trò</label>

                    <?php
                    // Lấy danh sách role từ DB
                    $db->query("SELECT role_id, name FROM roles");
                    $roles = $db->resultSet();
                    ?>

                    <select name="role" required>
                        <!-- Option mặc định -->
                        <option value="">-- Chọn vai trò --</option>

                        <?php
                        foreach ($roles as $r) {
                            $selected = (($_POST['role'] ?? '') == $r['role_id']) ? 'selected' : '';
                            echo "<option value=\"{$r['role_id']}\" $selected>{$r['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Địa chỉ -->
                <div class="form-group-address">
                    <label>Địa chỉ</label>
                    <input type="text" name="address" placeholder="Nhập địa chỉ..."
                        value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                </div>
                <!-- Trạng thái -->
                <div class="form-group-status">
                    <label>Trạng thái</label>
                    <select name="is_active">
                        <option value="1" <?= (($_POST['is_active'] ?? 1) == 1) ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="0" <?= (($_POST['is_active'] ?? 1) == 0) ? 'selected' : '' ?>>Khóa</option>
                    </select>
                </div>
                <!-- Nút Lưu -->
                <div>
                    <button type="submit" class="btn-add-user"><i class="fas fa-plus"></i> Thêm người dùng</button>
                </div>
            </form>
        </div>
    </section>
</main>