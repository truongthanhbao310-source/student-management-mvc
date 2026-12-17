<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-12">

    <!-- Tiêu đề và nút thêm lớp học -->
    <div class="d-flex flex-wrap justify-content-between 
                align-items-center mb-3">

        <h4>DANH SÁCH LỚP HỌC</h4>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>

            <a href="index.php?action=class-create"
               class="btn btn-success">
                + Thêm lớp học
            </a>

        <?php endif; ?>

    </div>

    <!-- Hiển thị thông báo -->
    <?php if ($flash): ?>

        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">

            <?= htmlspecialchars($flash['message']) ?>

        </div>

    <?php endif; ?>

    <!-- Bảng danh sách lớp học -->
    <div class="table-responsive">

        <table class="table table-striped table-hover 
                      border align-middle">

            <thead class="table-dark">

                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center">Số sinh viên</th>
                    <th class="text-center">Thao tác</th>
                </tr>

            </thead>

            <tbody>

                <!-- Kiểm tra danh sách lớp học -->
                <?php if (empty($classes)): ?>

                    <tr>
                        <td colspan="5"
                            class="text-center text-muted">

                            Không có lớp học nào trong danh sách.

                        </td>
                    </tr>

                <?php else: ?>

                    <!-- Duyệt danh sách lớp học -->
                    <?php foreach ($classes as $c): ?>

                        <tr>

                            <!-- Mã lớp -->
                            <td>
                                <strong>
                                    <?= htmlspecialchars($c['class_code']) ?>
                                </strong>
                            </td>

                            <!-- Tên lớp -->
                            <td>
                                <?= htmlspecialchars($c['class_name']) ?>
                            </td>

                            <!-- Ngành đào tạo -->
                            <td>
                                <?= htmlspecialchars($c['major_name']) ?>
                            </td>

                            <!-- Số lượng sinh viên -->
                            <td class="text-center">
                                <?= (int) $c['student_count'] ?>
                            </td>

                            <!-- Các nút thao tác -->
                            <td class="text-center">

                                <!-- Xem sinh viên thuộc lớp -->
                                <a href="index.php?action=students&amp;class_code=<?= urlencode($c['class_code']) ?>"
                                   class="btn btn-info btn-sm">

                                    Xem SV

                                </a>

                                <!-- Chỉ Admin được sửa và xóa -->
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                                    <!-- Nút sửa lớp -->
                                    <a href="index.php?action=class-edit&amp;id=<?= urlencode($c['class_code']) ?>"
                                       class="btn btn-warning btn-sm">

                                        Sửa

                                    </a>

                                    <!-- Form xóa lớp -->
                                    <form method="POST"
                                          action="index.php?action=class-delete&amp;id=<?= urlencode($c['class_code']) ?>"
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa lớp học này?');">

                                        <!-- Token bảo vệ biểu mẫu -->
                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($_SESSION['class_csrf_token']) ?>">

                                        <!-- Không cho xóa lớp còn sinh viên -->
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                <?= (int) $c['student_count'] > 0
                                                    ? 'disabled title="Lớp vẫn còn sinh viên"'
                                                    : '' ?>>

                                            Xóa

                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- Ghi chú cho quản trị viên -->
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>

        <p class="text-muted small">
            Chỉ có thể xóa lớp học không còn sinh viên.
        </p>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>