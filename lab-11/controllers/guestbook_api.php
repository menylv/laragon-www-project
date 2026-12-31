<?php

class Guestbook_Api extends Controller {

    private $model;

    public function __construct() {

        $this->model = $this->model("myguestbookmodel");

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Content-Type: application/json");

    }

    public function index($id = null) {

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        switch ($method) {

            // GET ALL RECORDS OR SPECIFIC RECORD
            case 'GET':

                if ($id === null) {

                    echo json_encode($this->model->readAll());

                } else {

                    $data = $this->model->readById($id);

                    if ($data) {

                        echo json_encode($data);

                    } else {

                        http_response_code(404);

                        echo json_encode([
                            "error" => "Entry not found"
                        ]);

                    }
                }

                break;


            // CREATE NEW RECORD
            case 'POST':

                $raw = file_get_contents("php://input");
                parse_str($raw, $input);

                if (!isset($input['name'], $input['email'], $input['comment'])) {

                    http_response_code(400);

                    echo json_encode([
                        "error" => "Missing required fields"
                    ]);

                    return;
                }

                $ok = $this->model->create($input);

                if ($ok) {

                    http_response_code(201);

                    echo json_encode([
                        "status" => "created"
                    ]);

                } else {

                    http_response_code(500);

                    echo json_encode([
                        "error" => "Create failed"
                    ]);

                }

                break;


            // UPDATE RECORD
            case 'PUT':

                if ($id === null) {

                    http_response_code(400);

                    echo json_encode([
                        "error" => "Missing ID"
                    ]);

                    return;
                }

                $raw = file_get_contents("php://input");
                parse_str($raw, $input);

                if (!isset($input['name'], $input['email'], $input['comment'])) {

                    http_response_code(400);

                    echo json_encode([
                        "error" => "Missing required fields"
                    ]);

                    return;
                }

                $input['id'] = $id;

                if (!$this->model->readById($id)) {

                    http_response_code(404);

                    echo json_encode([
                        "error" => "Entry not found"
                    ]);

                    return;
                }

                $ok = $this->model->update($input);

                if ($ok) {

                    echo json_encode([
                        "status" => "updated"
                    ]);

                } else {

                    http_response_code(500);

                    echo json_encode([
                        "error" => "Update failed"
                    ]);

                }

                break;


            // DELETE RECORD
            case 'DELETE':

                if ($id === null) {

                    http_response_code(400);

                    echo json_encode([
                        "error" => "Missing ID"
                    ]);

                    return;
                }

                if (!$this->model->readById($id)) {

                    http_response_code(404);

                    echo json_encode([
                        "error" => "Entry not found"
                    ]);

                    return;
                }

                $ok = $this->model->delete($id);

                if ($ok) {

                    echo json_encode([
                        "status" => "deleted"
                    ]);

                } else {

                    http_response_code(500);

                    echo json_encode([
                        "error" => "Delete failed"
                    ]);

                }

                break;


            // INVALID METHOD
            default:

                http_response_code(405);

                echo json_encode([
                    "error" => "Method not allowed"
                ]);

        }
    }
}

?>