<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }

    private function redirectToList() {
        header('Location: ' . BASE_URL . 'productcontroller/index');
        exit;
    }

    private function requireAdmin() {
        if (($_SESSION['staff']['role'] ?? '') !== 'Admin') {
            http_response_code(403);
            exit('Access Denied.');
        }
    }

    private function uploadImage() {
        $file = $_FILES['product_image'] ?? null;
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_CANT_WRITE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed. Check the file size and try again.');
        }

        $tmp = $file['tmp_name'];
        if (!is_uploaded_file($tmp) || (int)$file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must be 5 MB or smaller.');
        }

        $info = @getimagesize($tmp);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        $mime = $info['mime'] ?? '';
        if (!$info || !isset($allowed[$mime])) {
            throw new RuntimeException('Invalid file. Please upload a JPG, PNG, GIF or WEBP image.');
        }
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $detected = finfo_file($finfo, $tmp);
                finfo_close($finfo);
                if ($detected !== $mime) {
                    throw new RuntimeException('Invalid image file.');
                }
            }
        }

        $directory = __DIR__ . '/../images/';
        if (!is_dir($directory) || !is_writable($directory)) {
            throw new RuntimeException('The images folder is not writable.');
        }

        do {
            $name = bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
        } while (file_exists($directory . $name));

        if (!move_uploaded_file($tmp, $directory . $name)) {
            throw new RuntimeException('Unable to save the uploaded image.');
        }

        return $name;
    }

    private function removeFailedUpload($image) {
        if ($image !== null) {
            $path = __DIR__ . '/../images/' . $image;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", [
            "products" => $this->model->readAll(),
            "flash" => $flash
        ]);
    }

    public function details($id) {
        $product = $this->model->readById($id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }
        $this->view("productdetails", ["product" => $product]);
    }

    public function save() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToList();
        }
        $image = null;
        try {
            $image = $this->uploadImage();
            $data = $_POST;
            $data['product_image'] = $image ?? '';
            if ($this->model->create($data)) {
                $this->flash('Product created successfully.');
            } else {
                $this->removeFailedUpload($image);
                $this->flash('Unable to create the product.', 'danger');
            }
        } catch (PDOException $e) {
            $this->removeFailedUpload($image);
            $this->flash('Unable to save product. Check the product ID and data.', 'danger');
        } catch (RuntimeException $e) {
            $this->removeFailedUpload($image);
            $this->flash($e->getMessage(), 'danger');
        }
        $this->redirectToList();
    }

    public function edit($id) {
        $this->requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToList();
        }

        $data = $_POST;
        $existing = $this->model->readById($data['original_product_num'] ?? '');
        if (!$existing) {
            $this->flash('Product not found.', 'danger');
            $this->redirectToList();
        }

        $image = null;
        try {
            $image = $this->uploadImage();
            $data['product_image'] = $image ?? ($existing['fld_product_image'] ?? '');
            if ($this->model->update($data)) {
                $this->flash('Product updated successfully.');
            } else {
                $this->removeFailedUpload($image);
                $this->flash('Unable to update the product.', 'danger');
            }
        } catch (PDOException $e) {
            $this->removeFailedUpload($image);
            $this->flash('Unable to update product. Check the product ID and data.', 'danger');
        } catch (RuntimeException $e) {
            $this->removeFailedUpload($image);
            $this->flash($e->getMessage(), 'danger');
        }
        $this->redirectToList();
    }

    public function delete($id) {
        $this->requireAdmin();
        $product = $this->model->readById($id);
        if (!$product) {
            $this->flash('Product not found.', 'danger');
            $this->redirectToList();
        }
        try {
            if ($this->model->delete($id)) {
                $this->flash('Product deleted successfully.', 'danger');
            } else {
                $this->flash('Unable to delete the product.', 'danger');
            }
        } catch (PDOException $e) {
            $this->flash('Unable to delete product. It may be used in an order.', 'danger');
        }
        $this->redirectToList();
    }
}
