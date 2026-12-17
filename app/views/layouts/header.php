<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Hệ thống Quản lý Sinh viên</title>

    <!-- Liên kết Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Liên kết CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- Thanh điều hướng -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">

    <div class="container">

        <!-- Tên hệ thống -->
        <a class="navbar-brand fw-bold"
           href="index.php?action=students">

            QLSV MVC

        </a>

        <div class="d-flex align-items-center text-white">

            <!-- Kiểm tra người dùng đã đăng nhập -->
            <?php if (isset($_SESSION['user'])): ?>

                <!-- Nút quản lý sinh viên -->
                <a href="index.php?action=students"
                   class="btn btn-outline-light btn-sm me-2">

                    Sinh viên

                </a>

                <!-- Nút quản lý lớp học -->
                <a href="index.php?action=classes"
                   class="btn btn-outline-light btn-sm me-3">

                    Lớp học

                </a>

                <!-- Hiển thị thông tin tài khoản -->
                <span class="me-3">

                    Xin chào,

                    <strong>
                        <?= htmlspecialchars($_SESSION['user']['username']) ?>
                    </strong>

                    (<?= htmlspecialchars($_SESSION['user']['role']) ?>)

                </span>

                <!-- Nút đăng xuất -->
                <a href="index.php?action=logout"
                   class="btn btn-danger btn-sm">

                    Đăng xuất

                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>

<!-- Phần nội dung chính -->
<div class="container mb-5">

    <div class="row">