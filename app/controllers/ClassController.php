<?php
// app/controllers/ClassController.php

require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController {

    private $classModel;
    private $majorModel;

    // Hàm khởi tạo
    public function __construct() {

        // Khởi tạo Session nếu chưa có
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra người dùng đã đăng nhập chưa
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }

        // Khởi tạo kết nối cơ sở dữ liệu và Model
        $db = new DataBase();

        $this->classModel = new ClassModel($db);
        $this->majorModel = new MajorModel($db);

        // Tạo token bảo vệ biểu mẫu
        if (empty($_SESSION['class_csrf_token'])) {
            $_SESSION['class_csrf_token'] = 
                bin2hex(random_bytes(32));
        }
    }

    // 1. Hiển thị danh sách lớp học
    public function index() {

        // Lấy danh sách lớp và số lượng sinh viên
        $classes = $this->classModel->allWithStudentCount();

        // Lấy thông báo từ Session
        $flash = $_SESSION['class_flash'] ?? null;
        unset($_SESSION['class_flash']);

        // Gọi View hiển thị danh sách lớp
        require_once __DIR__ . '/../views/classes/index.php';
    }

    // 2. Thêm lớp học
    public function create() {

        // Kiểm tra quyền quản trị viên
        $this->requireAdmin();

        $error = '';

        // Lấy danh sách ngành đào tạo
        $majors = $this->majorModel->all();

        // Khởi tạo dữ liệu biểu mẫu
        $class = [
            'class_code' => '',
            'class_name' => '',
            'major_code' => ''
        ];

        // Kiểm tra yêu cầu gửi từ biểu mẫu
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->verifyCsrf();

            // Nhận dữ liệu người dùng nhập
            $class = [
                'class_code' => $this->postValue('class_code'),
                'class_name' => $this->postValue('class_name'),
                'major_code' => $this->postValue('major_code')
            ];

            // Kiểm tra dữ liệu
            $error = $this->validateClass($class, $majors);

            if ($error === '') {

                try {

                    // Kiểm tra mã lớp đã tồn tại chưa
                    $existing = $this->classModel->findById(
                        $class['class_code']
                    );

                    if ($existing) {

                        $error = "Mã lớp này đã tồn tại!";

                    } elseif ($this->classModel->create(
                        $class['class_code'],
                        $class['class_name'],
                        $class['major_code']
                    )) {

                        $this->redirectToList(
                            'success',
                            'Thêm lớp học thành công!'
                        );

                    } else {

                        $error = "Thêm lớp học thất bại!";
                    }

                } catch (PDOException $e) {

                    $error = "Không thể thêm lớp học. 
                              Vui lòng kiểm tra lại dữ liệu!";
                }
            }
        }

        // Gọi View thêm lớp học
        require_once __DIR__ . '/../views/classes/create.php';
    }

    // 3. Cập nhật thông tin lớp học
    public function edit($id = null) {

        $this->requireAdmin();

        // Tìm lớp theo mã lớp được truyền vào
        $class = is_string($id) && $id !== ''
            ? $this->classModel->findById($id)
            : false;

        // Nếu lớp không tồn tại
        if (!$class) {

            $this->redirectToList(
                'danger',
                'Không tìm thấy lớp học!'
            );
        }

        $error = '';

        // Lấy danh sách ngành đào tạo
        $majors = $this->majorModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->verifyCsrf();

            // Nhận thông tin cần cập nhật
            $class['class_name'] = 
                $this->postValue('class_name');

            $class['major_code'] = 
                $this->postValue('major_code');

            // Kiểm tra dữ liệu, không kiểm tra lại mã lớp
            $error = $this->validateClass(
                $class,
                $majors,
                false
            );

            if ($error === '') {

                try {

                    // Gọi Model cập nhật lớp
                    if ($this->classModel->update(
                        $class['class_code'],
                        $class['class_name'],
                        $class['major_code']
                    )) {

                        $this->redirectToList(
                            'success',
                            'Cập nhật lớp học thành công!'
                        );
                    }

                    $error = "Cập nhật lớp học thất bại!";

                } catch (PDOException $e) {

                    $error = "Không thể cập nhật lớp học.
                              Vui lòng kiểm tra lại dữ liệu!";
                }
            }
        }

        // Gọi View cập nhật
        require_once __DIR__ . '/../views/classes/edit.php';
    }

    // 4. Xóa lớp học
    public function delete($id = null) {

        $this->requireAdmin();

        // Chỉ cho phép xóa bằng phương thức POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            header('Allow: POST');

            exit('Phương thức yêu cầu không hợp lệ!');
        }

        $this->verifyCsrf();

        // Kiểm tra mã lớp
        if (!is_string($id) || $id === '') {

            $this->redirectToList(
                'danger',
                'Không tìm thấy lớp học!'
            );
        }

        try {

            // Gọi phương thức xóa trong Model
            $result = $this->classModel->delete($id);

            // Lớp còn sinh viên
            if ($result === 'has_students') {

                $this->redirectToList(
                    'danger',
                    'Không thể xóa lớp vì vẫn còn sinh viên!'
                );

            // Xóa thành công
            } elseif ($result === 'deleted') {

                $this->redirectToList(
                    'success',
                    'Xóa lớp học thành công!'
                );

            } else {

                $this->redirectToList(
                    'danger',
                    'Không tìm thấy lớp học!'
                );
            }

        } catch (PDOException $e) {

            $this->redirectToList(
                'danger',
                'Xóa lớp học thất bại!'
            );
        }
    }

    // 5. Kiểm tra quyền quản trị viên
    private function requireAdmin() {

        if ($_SESSION['user']['role'] !== 'admin') {

            http_response_code(403);

            exit("<h3 style='color:red; text-align:center;'>
                    Truy cập bị từ chối: 
                    Bạn không có quyền thực hiện chức năng này!
                  </h3>");
        }
    }

    // 6. Kiểm tra token bảo vệ biểu mẫu
    private function verifyCsrf() {

        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) ||
            !hash_equals(
                $_SESSION['class_csrf_token'],
                $token
            )) {

            http_response_code(403);

            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang!');
        }
    }

    // 7. Lấy dữ liệu từ biểu mẫu POST
    private function postValue($key) {

        return isset($_POST[$key]) &&
               is_string($_POST[$key])
               ? trim($_POST[$key])
               : '';
    }

    // 8. Kiểm tra dữ liệu lớp học
    private function validateClass(
        $class,
        $majors,
        $validateCode = true
    ) {

        // Kiểm tra mã lớp
        if ($validateCode && 
            !preg_match(
                '/^[A-Za-z0-9_-]{1,15}$/D',
                $class['class_code']
            )) {

            return 'Mã lớp phải có từ 1 đến 15 ký tự,
                    chỉ gồm chữ, số, dấu gạch ngang
                    hoặc gạch dưới!';
        }

        // Kiểm tra tên lớp
        if (!preg_match(
            '/^.{1,100}$/uD',
            $class['class_name']
        )) {

            return 'Tên lớp phải có từ 1 đến 100 ký tự!';
        }

        // Kiểm tra ngành đào tạo có tồn tại không
        foreach ($majors as $m) {

            if ($m['major_code'] === $class['major_code']) {

                return '';
            }
        }

        return 'Vui lòng chọn ngành đào tạo hợp lệ!';
    }

    // 9. Chuyển về danh sách lớp và hiển thị thông báo
    private function redirectToList($type, $message) {

        $_SESSION['class_flash'] = [
            'type' => $type,
            'message' => $message
        ];

        header("Location: index.php?action=classes");
        exit();
    }
}