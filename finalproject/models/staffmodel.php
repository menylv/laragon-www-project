<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a223717 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function validStaff($data) {
        foreach (['staff_num', 'staff_name', 'staff_phone', 'staff_email', 'staff_role'] as $field) {
            if (!isset($data[$field]) || !is_string($data[$field]) || trim($data[$field]) === '') {
                return false;
            }
        }

        return filter_var($data['staff_email'], FILTER_VALIDATE_EMAIL) !== false
            && in_array($data['staff_role'], ['Admin', 'Normal Staff'], true);
    }

    public function create($data) {
        if (!$this->validStaff($data) ||
            !isset($data['staff_password']) ||
            !is_string($data['staff_password']) ||
            $data['staff_password'] === '') {
            return false;
        }

        $sql = "INSERT INTO tbl_staffs_a223717
                (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email,
                 fld_staff_password, fld_staff_role)
                VALUES (:staff_num, :staff_name, :staff_phone, :staff_email,
                        :staff_password, :staff_role)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'], PDO::PARAM_STR);

        $stmt->bindValue(':staff_password', md5($data['staff_password']), PDO::PARAM_STR);
        $stmt->bindValue(':staff_role', $data['staff_role'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a223717 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        if (!$this->validStaff($data) ||
            !isset($data['original_staff_num']) ||
            !is_string($data['original_staff_num']) ||
            trim($data['original_staff_num']) === '') {
            return false;
        }

        $password = $data['staff_password'] ?? '';
        if (!is_string($password)) {
            return false;
        }

        $sql = "UPDATE tbl_staffs_a223717
                SET fld_staff_num = :new_staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email,
                    fld_staff_role = :staff_role,
                    fld_staff_password = COALESCE(:staff_password, fld_staff_password)
                WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':original_staff_num', $data['original_staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':new_staff_num', $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_name', $data['staff_name'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone', $data['staff_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_email', $data['staff_email'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_role', $data['staff_role'], PDO::PARAM_STR);

        if ($password === '') {
            $stmt->bindValue(':staff_password', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':staff_password', md5($password), PDO::PARAM_STR);
        }

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a223717 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
