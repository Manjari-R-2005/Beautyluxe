<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST["firstName"] ?? '';
    $lastName = $_POST["lastName"] ?? '';
    $dob = $_POST["dob"] ?? '';
    $gender = $_POST["gender"] ?? '';
    $address = $_POST["address"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $state = $_POST["state"] ?? '';
    $zipcode = $_POST["zipcode"] ?? '';
    $country = $_POST["country"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    // Upload profile picture
    if (isset($_FILES["profilePic"])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = basename($_FILES["profilePic"]["name"]);
        $targetPath = $uploadDir . $fileName;
        move_uploaded_file($_FILES["profilePic"]["tmp_name"], $targetPath);
    }

    // Save or process data here (e.g., store in database)
    // For demo purposes, just return success
    http_response_code(200);
    echo "Registration successful!";
} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
?>
