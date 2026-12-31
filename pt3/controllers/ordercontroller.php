<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->detailModel = $this->model("orderdetailmodel");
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
        $this->view("orders", ["flash" => $flash, 
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function save() {
        $data = $_POST;
        try {
            $success = ($this->orderModel->create($data) !== false);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order created successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'ordercontroller/index');
        exit;
    }

    public function edit($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        try {
            $success = $this->orderModel->update($data);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order updated successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'ordercontroller/index');
        exit;
    }

    public function delete($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        try {
            $success = $this->orderModel->delete($id);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }
        header('Location: ' . BASE_URL . 'ordercontroller/index');
        exit;
    }

    
    public function invoice($id = null) {
        if ($id === null || $id === '') {
            exit;
        }
        $order = $this->orderModel->readById($id);
        if (!$order) {
            exit;
        }
        $this->view("invoice", [
            "order" => $order,
            "details" => $this->detailModel->readByOrder($id)
        ]);
    }
}
