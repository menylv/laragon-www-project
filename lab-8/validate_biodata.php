<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['biodata_form'])) {
    exit("Invalid access.");
}

unset($_SESSION['biodata']);   // clear any stale data from a previous attempt

$valid_universities = ["UM", "UPM", "USM", "UIAM", "UTM", "UTP", "UUM", "UTHM", "UKM"];

// Helper: always return a trimmed string (protects against name[]=x style attacks)
function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

$data = [
    "name"       => field('name'),
    "age"        => field('age'),
    "gender"     => field('gender'),
    "address"    => field('address'),
    "email"      => field('email'),
    "dob"        => field('dob'),
    "height"     => field('height'),
    "phone"      => field('phone'),
    "color"      => field('color'),
    "fbtwig"     => field('fbtwig'),
    "photo"      => $_FILES['photo']['name'] ?? null,
    "university" => field('university'),
    "matricnum"  => field('matricnum')
];

$errors = [];

if ($data['name'] == '') {
    $errors[] = "Please insert your name.";
}

if (filter_var($data['age'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 100]
]) === false) {
    $errors[] = "Age must be an integer between 0 and 100.";
}

if (!in_array($data['gender'], ['male', 'female'], true)) {
    $errors[] = "Please select a valid sex.";
}

if ($data['address'] == '') {
    $errors[] = "Please insert your address.";
} elseif (strlen($data['address']) > 255) {
    $errors[] = "Address cannot exceed 255 characters.";
}

if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false ||
    !preg_match('/.+@.*[Uu][Kk][Mm].*/', $data['email'])) {
    $errors[] = "Please enter a valid email address.";
}

$dob_time = strtotime($data['dob']);

if ($data['dob'] === '' || $dob_time === false) {
    $errors[] = "Please enter a valid date of birth.";
}

if (filter_var($data['height'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 100, 'max_range' => 200]
]) === false) {
    $errors[] = "Height must be between 100 and 200 cm.";
}

if (!preg_match('/^\+60\d{2}-\d{7}$/', $data['phone'])) {
    $errors[] = "Phone number must follow +60##-####### format.";
}

if (!preg_match('/^#[a-fA-F0-9]{6}$/', $data['color'])) {
    $errors[] = "Please select a valid colour.";
}

if (filter_var($data['fbtwig'], FILTER_VALIDATE_URL) === false) {
    $errors[] = "Please enter a valid URL.";
}

if ($data['photo'] == '') {
    $errors[] = "Select a valid photo.";
}

if (!in_array($data['university'], $valid_universities, true)) {
    $errors[] = "Please select a valid university.";
}

if ($data['matricnum'] == '') {
    $errors[] = "Please insert your matric number.";
}

// ---------- File upload (only when all other validation passed) ----------
if (empty($errors)) {

    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "The photo could not be uploaded. Please try again.";
    } else {
        $file_name = $_FILES['photo']['name'];
        $file_size = $_FILES['photo']['size'];
        $file_tmp  = $_FILES['photo']['tmp_name'];

        $file_name_parts = explode('.', $file_name);
        $file_ext = strtolower(end($file_name_parts));
        $target_name = uniqid() . '.' . $file_ext;   // unique name avoids collisions
        $target_dir  = __DIR__ . "/uploads/";
        $target_file = $target_dir . $target_name;

        $extensions = array("jpeg", "jpg", "png");

        if (in_array($file_ext, $extensions) === false) {
            $errors[] = "Extension not allowed, please choose either a " .
                        implode(', ', $extensions) . " file.";
        }

        if ($file_size > 2097152) {
            $errors[] = 'File size must not more than 2 MB';
        }

        // Real MIME type detected from the file content (not the name / browser value)
        $image_info = @getimagesize($file_tmp);
        $file_mime  = $image_info['mime'] ?? '';
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file_mime, $allowed_types, true)) {
            $errors[] = 'Only JPG, PNG, and JPEG files are allowed.';
        }

        if (file_exists($target_file)) {
            $errors[] = 'Sorry, file already exists.';
        }

        if (empty($errors)) {
            if (!move_uploaded_file($file_tmp, $target_file)) {
                $errors[] = "The photo could not be saved in the uploads folder.";
            } else {
                $data['photo'] = $target_name;   // store the new name, not the client name
            }
        }
    }
}

if (!empty($errors)) {
    echo "<h2>Validation Errors</h2>";
    echo "<ul>";

    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }

    echo "</ul>";

    echo count($errors) . " error(s) detected.";
    exit();
}

$_SESSION['biodata'] = $data;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Validate Biodata</title>
</head>
<body>

    <h1>Validate Biodata</h1>

    <p>Please review your biodata before saving.</p>

    <form action="save_biodata.php" method="post">

        <table border="1" cellpadding="10">

            <tr>
                <td>Name</td>
                <td><?= htmlspecialchars($data['name']); ?></td>
            </tr>

            <tr>
                <td>Age</td>
                <td><?= htmlspecialchars($data['age']); ?></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td><?= htmlspecialchars($data['gender']); ?></td>
            </tr>

            <tr>
                <td>Address</td>
                <td><?= nl2br(htmlspecialchars($data['address'])); ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td><?= htmlspecialchars($data['email']); ?></td>
            </tr>

            <tr>
                <td>Date of Birth</td>
                <td><?= htmlspecialchars(date("d-m-Y", strtotime($data['dob']))); ?></td>
            </tr>

            <tr>
                <td>Height</td>
                <td><?= htmlspecialchars($data['height']); ?> cm</td>
            </tr>

            <tr>
                <td>Phone Number</td>
                <td><?= htmlspecialchars($data['phone']); ?></td>
            </tr>

            <tr>
                <td>Favourite Colour</td>
                <td><?= htmlspecialchars($data['color']); ?></td>
            </tr>

            <tr>
                <td>Social Media URL</td>
                <td><?= htmlspecialchars($data['fbtwig']); ?></td>
            </tr>

            <tr>
                <td>Photo</td>
                <td><?= htmlspecialchars($data['photo']); ?></td>
            </tr>

            <tr>
                <td>University</td>
                <td><?= htmlspecialchars($data['university']); ?></td>
            </tr>

            <tr>
                <td>Matric Number</td>
                <td><?= htmlspecialchars($data['matricnum']); ?></td>
            </tr>

        </table>
        <br><br>

        <button type="button" onclick="history.back()">Back</button>

        <input type="submit" name="biodata_validate" value="Save My Biodata">

    </form>

</body>
</html>
