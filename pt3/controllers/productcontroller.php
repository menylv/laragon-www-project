<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
    }

    
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", ["flash" => $flash, "products" => $records]);
    }

    public function save() {
        $data = $_POST;
        try {
            $success = $this->model->create($data);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Product created successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'productcontroller/index');
        exit;
    }

    public function edit($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        try {
            $success = $this->model->update($data);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Product updated successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'productcontroller/index');
        exit;
    }

    public function delete($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        try {
            $success = $this->model->delete($id);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Product deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'productcontroller/index');
        exit;
    }
}
