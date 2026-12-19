
<?php

session_start();

require_once __DIR__ . "/../models/dbConnect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/adminRegister.html");
    exit;
}

// Allow registration only when no Admin exists.
$checkSql = "SELECT COUNT(*) AS total FROM admin";
$checkResult = mysqli_query($conn, $checkSql);

if (!$checkResult) {
    die("Unable to verify Admin registration.");
}

$adminCount = mysqli_fetch_assoc($checkResult)["total"];

if ($adminCount > 0) {
    header("Location: ../views/login.html?role=admin");
    exit;
}

$name = trim($_POST["fullname"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$error = "";

// Name validation
if ($name === "") {
    $error = "Name cannot be empty.";
} elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $error = "Name should contain only letters and spaces.";
} elseif (strlen($name) > 100) {
    $error = "Name is too long.";
}

// Email validation
elseif ($email === "") {
    $error = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}

// Password validation
elseif (strlen($password) < 6 ||
        !preg_match("/[0-9]/", $password)) {
    $error = "Password must contain at least 6 characters and one number.";
}

// Confirm password
elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
}

// Check duplicate email
if ($error === "") {

    $checkEmail = $conn->prepare(
        "SELECT admin_id FROM admin WHERE admin_email = ? LIMIT 1"
    );

    if (!$checkEmail) {
        $error = "Unable to check email.";
    } else {

        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();

        $result = $checkEmail->get_result();

        if ($result->num_rows > 0) {
            $error = "This email is already registered.";
        }

        $checkEmail->close();
    }
}

// Insert Admin
if ($error === "") {

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO admin
        (admin_name, admin_email, password, status)
        VALUES (?, ?, ?, 'active')"
    );

    if (!$stmt) {
        $error = "Unable to prepare registration.";
    } else {

        $stmt->bind_param(
            "sss",
            $name,
            $email,
            $passwordHash
        );

        if ($stmt->execute()) {

            $stmt->close();
            $conn->close();

            header("Location: ../views/login.html?role=admin");
            exit;

        } else {
            $error = "Registration failed. Please try again.";
        }

        $stmt->close();
    }
}

$conn->close();

header(
    "Location: ../views/adminRegister.html?error=" .
    urlencode($error)
);

exit;

?>
