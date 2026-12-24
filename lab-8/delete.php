<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Guard clause
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (!isset($_GET['id']))) {
    exit('Use list.php to open an entry for deleting.');
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    exit('Invalid entry ID.');
}
else {

    require_once "db.php";

    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("DELETE FROM myguestbook WHERE id = :record_id");

        $stmt->bindParam(':record_id', $id, PDO::PARAM_INT);

        $stmt->execute();

        $_SESSION['flash_message'] = 'The comment was deleted successfully.';
        header("Location: list.php");
        exit();

    }

    catch(PDOException $e) {
        echo "Error: " . htmlspecialchars($e->getMessage());
    }

    $conn = null;
}

?>
