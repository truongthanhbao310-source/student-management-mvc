<?php
// routes/Router.php

class Router {

    private $routes = [];

    // Hàm khởi tạo các Route
    public function __construct() {

        // --- 1. Nhóm Xác thực (Auth) ---
        $this->addRoute('login',  'AuthController', 'login');
        $this->addRoute('logout', 'AuthController', 'logout');

        // --- 2. Nhóm Quản lý Sinh viên ---
        $this->addRoute('students',       'StudentController', 'index');
        $this->addRoute('student-detail', 'StudentController', 'detail');
        $this->addRoute('student-create', 'StudentController', 'create');
        $this->addRoute('student-edit',   'StudentController', 'edit');
        $this->addRoute('student-delete', 'StudentController', 'delete');
<<<<<<< HEAD
=======

>>>>>>> origin/main
        // --- 3. Nhóm Quản lý Lớp học ---
        $this->addRoute('classes',      'ClassController', 'index');
        $this->addRoute('class-create', 'ClassController', 'create');
        $this->addRoute('class-edit',   'ClassController', 'edit');
        $this->addRoute('class-delete', 'ClassController', 'delete');
<<<<<<< HEAD

=======
>>>>>>> origin/main
    }

    // Phương thức đăng ký Route
    private function addRoute($action, $controller, $method) {

        $this->routes[$action] = [

            'controller' => $controller,
            'method'     => $method
        ];
    }

    // Phương thức điều hướng yêu cầu
    public function dispatch() {

        // Lấy action từ URL, mặc định là students
        $action = isset($_GET['action'])
            ? $_GET['action']
            : 'students';

        // Kiểm tra Route có tồn tại không
        if (array_key_exists($action, $this->routes)) {

            // Xác định Controller và phương thức
            $controllerName = $this->routes[$action]['controller'];
            $methodName = $this->routes[$action]['method'];

            // Xác định đường dẫn file Controller
            $controllerFile = __DIR__ . "/../app/controllers/" 
                            . $controllerName . ".php";

            // Kiểm tra file Controller
            if (file_exists($controllerFile)) {

                require_once $controllerFile;

                // Khởi tạo đối tượng Controller
                $controllerObject = new $controllerName();

                // Lấy tham số id trên URL
                $id = isset($_GET['id'])
                    ? $_GET['id']
                    : null;

                // Gọi phương thức tương ứng
                if ($id !== null) {

                    $controllerObject->$methodName($id);

                } else {

                    $controllerObject->$methodName();
                }

            } else {

                die("Lỗi hệ thống: Không tìm thấy file Controller: "
                    . $controllerName);
            }

        } else {

            // Hiển thị lỗi nếu Route không tồn tại
            http_response_code(404);

            echo "<h1 style='text-align:center; margin-top:50px;'>
                    404 - Trang bạn yêu cầu không tồn tại!
                  </h1>";
        }
    }
}