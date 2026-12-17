<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-8 offset-md-2">

    <div class="card shadow">

        <!-- Tiêu đề biểu mẫu cập nhật -->
        <div class="card-header bg-warning text-dark">

            <h4 class="mb-0">
                CẬP NHẬT THÔNG TIN LỚP HỌC
            </h4>

        </div>

        <div class="card-body">

            <!-- Hiển thị thông báo lỗi -->
            <?php if (!empty($error)): ?>

                <div class="alert alert-danger">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>

            <!-- Biểu mẫu cập nhật lớp học -->
            <form method="POST"
                  action="index.php?action=class-edit&amp;id=<?= urlencode($class['class_code']) ?>">

                <!-- Token bảo vệ biểu mẫu -->
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['class_csrf_token']) ?>">

                <!-- Hiển thị mã lớp hiện tại -->
                <div class="mb-3">

                    <label class="form-label" for="class_code">
                        Mã lớp (Chỉ xem)
                    </label>

                    <input type="text"
                           id="class_code"
                           class="form-control"
                           value="<?= htmlspecialchars($class['class_code']) ?>"
                           disabled>

                </div>

                <!-- Cập nhật tên lớp -->
                <div class="mb-3">

                    <label class="form-label" for="class_name">
                        Tên lớp
                    </label>

                    <input type="text"
                           id="class_name"
                           name="class_name"
                           class="form-control"
                           maxlength="100"
                           value="<?= htmlspecialchars($class['class_name']) ?>"
                           required>

                </div>

                <!-- Cập nhật ngành đào tạo -->
                <div class="mb-3">

                    <label class="form-label" for="major_code">
                        Ngành đào tạo
                    </label>

                    <select id="major_code"
                            name="major_code"
                            class="form-select"
                            required>

                        <!-- Duyệt danh sách ngành đào tạo -->
                        <?php foreach ($majors as $m): ?>

                            <option value="<?= htmlspecialchars($m['major_code']) ?>"
                                <?= $class['major_code'] === $m['major_code']
                                    ? 'selected' : '' ?>>

                                <?= htmlspecialchars($m['major_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- Nút cập nhật thông tin -->
                <button type="submit" class="btn btn-warning">
                    Cập nhật
                </button>

                <!-- Nút hủy bỏ -->
                <a href="index.php?action=classes"
                   class="btn btn-secondary">

                    Hủy bỏ

                </a>

            </form>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>