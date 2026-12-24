<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['biodata_validate'])) {
    exit('Invalid access.');
}

if (!isset($_SESSION['biodata']) || !is_array($_SESSION['biodata'])) {
    exit('No biodata found in the session. Please submit the form again.');
}

$data = $_SESSION['biodata'];

require_once "db.php";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("INSERT INTO biodata (
        name, age, gender, address, email, dob,
        height, phone, color, fbtwig, photo,
        university, matricnum
    ) VALUES (
        :name, :age, :gender, :address, :email, :dob,
        :height, :phone, :color, :fbtwig, :photo,
        :university, :matricnum
    )");

    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':age', $age);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':dob', $dob);
    $stmt->bindParam(':height', $height);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':color', $color);
    $stmt->bindParam(':fbtwig', $fbtwig);
    $stmt->bindParam(':photo', $photo);
    $stmt->bindParam(':university', $university);
    $stmt->bindParam(':matricnum', $matricnum);

    $name = $data['name'];
    $age = $data['age'];
    $gender = $data['gender'];
    $address = $data['address'];
    $email = $data['email'];
    $dob = $data['dob'];
    $height = $data['height'];
    $phone = $data['phone'];
    $color = $data['color'];
    $fbtwig = $data['fbtwig'];
    $photo = $data['photo'];
    $university = $data['university'];
    $matricnum = $data['matricnum'];

    $stmt->execute();
    unset($_SESSION['biodata']);   // prevent duplicate rows on refresh
    echo 'Biodata saved successfully.';
}

catch(PDOException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}

$conn = null;

?>
