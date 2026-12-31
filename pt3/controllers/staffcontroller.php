<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

   
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("staffs", ["flash" => $flash, "staffs" => $this->model->readAll()]);
    }

    public function save() {
        try {
            $success = $this->model->create($_POST);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Staff created successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'staffcontroller/index');
        exit;
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }
        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        try {
            $success = $this->model->update($_POST);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Staff updated successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'staffcontroller/index');
        exit;
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }
        try {
            $success = $this->model->delete($id);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Staff deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'staffcontroller/index');
        exit;
    }
}
