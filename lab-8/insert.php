<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['add_form'])) {

    require_once "db.php";

    // Give value to the variables
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : null;
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : null;
    $postdate = date("Y-m-d", time());
    $posttime = date("H:i:s", time());
    $comment = is_string($_POST['comment'] ?? null) ? trim($_POST['comment']) : null;

    // Guard: name[]=x makes $_POST['name'] an array
    if (!is_string($name) || !is_string($email) || !is_string($comment)) {
        http_response_code(400);
        exit('Please submit valid text values.');
    }

    if ($name === '' || $comment === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        http_response_code(400);
        exit('Please enter a name, a valid email address, and a comment.');
    }

    try {

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("INSERT INTO myguestbook(user, email, postdate, posttime, comment)
            VALUES (:user, :email, :pdate, :ptime, :comment)");

        $stmt->bindParam(':user', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':pdate', $postdate, PDO::PARAM_STR);
        $stmt->bindParam(':ptime', $posttime, PDO::PARAM_STR);
        $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);

        $stmt->execute();

        $_SESSION['flash_message'] = 'Your comment was added successfully.';
        header("Location: list.php");
        exit();

    }

    catch(PDOException $e) {
        echo "Error: " . htmlspecialchars($e->getMessage());
    }

    $conn = null;
}

?>
