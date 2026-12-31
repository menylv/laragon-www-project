<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

   
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }
        $_SESSION['current_order_num'] = $orderNum;
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("orderdetails", ["flash" => $flash, 
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $data = $_POST;
        try {
            $success = $this->detailModel->create($data);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order detail created successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($data['order_num']));
        exit;
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $data = $_POST;
        $detail = $this->detailModel->readById($data['detail_num']);
        if (!$detail) {
            exit;
        }

        try {
            $success = $this->detailModel->update($data);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order detail updated successfully.', 'success');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($detail['fld_order_num']));
        exit;
    }

    public function delete($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        try {
            $success = $this->detailModel->delete($id);
        } catch (PDOException $e) {
            $success = false;
        }

        if ($success) {
            $this->flash('Order detail deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to complete the operation.', 'danger');
        }

        header('Location: ' . BASE_URL . 'orderdetailcontroller/index/' . rawurlencode($detail['fld_order_num']));
        exit;
    }
}
