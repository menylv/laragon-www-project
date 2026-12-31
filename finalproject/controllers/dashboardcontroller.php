<?php

require_once __DIR__ . '/../core/geminiservice.php';

class DashboardController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("dashboardmodel");
    }

    public function index() {
        if (($_SESSION['staff']['role'] ?? '') !== 'Admin') {
            http_response_code(403);
            exit('Access Denied.');
        }

        $monthlySales = $this->model->monthlySales();
        $bestSellers = $this->model->bestSellingProducts();

        $fingerprint = hash('sha256', serialize([$monthlySales, $bestSellers, GEMINI_MODEL]));
        $cached = $_SESSION['dashboard_analysis'] ?? null;
        $analysis = null;
        $error = null;

        if (is_array($cached) && ($cached['fingerprint'] ?? '') === $fingerprint
            && isset($cached['analysis'])) {
            $analysis = $cached['analysis'];
        } else {
            try {
                $gemini = new GeminiService();
                $analysis = $gemini->analyze($monthlySales, $bestSellers);
                $_SESSION['dashboard_analysis'] = [
                    'fingerprint' => $fingerprint,
                    'analysis' => $analysis
                ];
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->view("dashboard", [
            "monthlySales" => $monthlySales,
            "bestSellers" => $bestSellers,
            "analysis" => $analysis,
            "error" => $error
        ]);
    }
}
