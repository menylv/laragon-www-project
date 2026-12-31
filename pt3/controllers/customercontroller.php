<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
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
        $this->view("customers", ["flash" => $flash, "customers" => $this->model->readAll()]);
    }

    public function save() {
        try {
            $success = $this->model->create($_POST);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Customer created successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'customercontroller/index');
        exit;
    }

    public function edit($id) {
        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }
        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
        try {
            $success = $this->model->update($_POST);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Customer updated successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'customercontroller/index');
        exit;
    }

    public function delete($id) {
        $acustomer = $this->model->readById($id);
        if (!$acustomer) {
            exit;
        }
        try {
            $success = $this->model->delete($id);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Customer deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'customercontroller/index');
        exit;
    }
}
