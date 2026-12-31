<?php

require_once __DIR__ . '/../core/turnstile.php';

class AuthController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("authmodel");
    }

    public function index() {

        if (!empty($_SESSION['staff'])) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $this->view("login");
    }

    private function verifyCaptcha($token) {

        if (!is_string($token) ||
            $token === '' ||
            strlen($token) > 2048) {
            return false;
        }

        if (!function_exists('curl_init')) {
            return false;
        }

        $data = [
            'secret' => TURNSTILE_SECRET_KEY,
            'response' => $token
        ];

        $ch = curl_init(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify'
        );

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        unset($ch);
        if ($response === false || $status !== 200) {
            return false;
        }

        $result = json_decode($response, true);

        return !empty($result['success']) &&
            ($result['hostname'] ?? '') === 'lrgs.ftsm.ukm.my' &&
            ($result['action'] ?? '') === 'login';
    }

    public function authenticate() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'authcontroller');
            exit;
        }

        $captcha = $_POST['cf-turnstile-response'] ?? '';

        if (!$this->verifyCaptcha($captcha)) {

            $this->view("login", [
                "error" => "CAPTCHA verification failed. Please try again."
            ]);

            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $staff = $this->model->findByEmail($email);

        if ($staff && !empty($password) &&
            !empty($staff['fld_staff_password']) &&
            hash_equals($staff['fld_staff_password'], md5($password))) {

            session_regenerate_id(true);

            $_SESSION['staff'] = [
                'id' => $staff['fld_staff_num'],
                'name' => $staff['fld_staff_name'],
                'email' => $staff['fld_staff_email'],
                'role' => $staff['fld_staff_role']
            ];

            $_SESSION['logout_token'] = bin2hex(random_bytes(32));

            header('Location: ' . BASE_URL);
            exit;

        } else {

            $this->view("login", [
                "error" => "Invalid email or password."
            ]);
        }
    }

    public function logout() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
            empty($_SESSION['logout_token']) ||
            !hash_equals($_SESSION['logout_token'], $_POST['token'] ?? '')) {

            http_response_code(403);
            exit('Invalid logout request.');
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }

        session_destroy();

        header('Location: ' . BASE_URL . 'authcontroller');
        exit;
    }
}