<?php
// app/models/ClassModel.php

require_once __DIR__ . '/../../config/DataBase.php';

class ClassModel {

    // Các thuộc tính của lớp học
    public $class_code;
    public $class_name;
    public $major_code;

    private $db;

    // Hàm khởi tạo kết nối cơ sở dữ liệu
    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    // 1. Lấy danh sách tất cả lớp học
    public function all() {
        $pdo = $this->db->getConnection();

        $sql = "SELECT c.*, m.major_name
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                ORDER BY c.class_code ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // 2. Tìm lớp học theo mã lớp
    public function findById($class_code) {
        $pdo = $this->db->getConnection();

        $sql = "SELECT * FROM classes
                WHERE class_code = :code LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch();
    }

    // 3. Lấy danh sách lớp và số lượng sinh viên
    public function allWithStudentCount() {
        $pdo = $this->db->getConnection();

        $sql = "SELECT c.*, m.major_name,
                       (SELECT COUNT(*)
                        FROM students s
                        WHERE s.class_code = c.class_code)
                        AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                ORDER BY c.class_code ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // 4. Thêm lớp học mới
    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();

        $sql = "INSERT INTO classes
                (class_code, class_name, major_code)
                VALUES (:code, :name, :major)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // 5. Cập nhật thông tin lớp học
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();

        $sql = "UPDATE classes
                SET class_name = :name,
                    major_code = :major
                WHERE class_code = :code";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);

        return $stmt->execute();
    }

    // 6. Xóa lớp học
    public function delete($class_code) {
        $pdo = $this->db->getConnection();

        // Bắt đầu giao dịch
        $pdo->beginTransaction();

        try {

            // Kiểm tra lớp học có tồn tại không
            // Đồng thời khóa bản ghi trong quá trình xử lý
            $sql = "SELECT class_code FROM classes
                    WHERE class_code = :code FOR UPDATE";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':code' => $class_code]);

            if (!$stmt->fetch()) {
                $pdo->rollBack();
                return 'not_found';
            }

            // Kiểm tra lớp còn sinh viên hay không
            $sql = "SELECT student_id FROM students
                    WHERE class_code = :code
                    LIMIT 1 FOR UPDATE";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':code' => $class_code]);

            // Nếu lớp còn sinh viên thì không thực hiện xóa
            if ($stmt->fetch()) {
                $pdo->rollBack();
                return 'has_students';
            }

            // Thực hiện xóa lớp học
            $sql = "DELETE FROM classes
                    WHERE class_code = :code";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':code' => $class_code]);

            // Xác nhận giao dịch thành công
            $pdo->commit();

            return 'deleted';

        } catch (PDOException $e) {

            // Hoàn tác giao dịch nếu xảy ra lỗi
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}