<?php

session_start();

require_once __DIR__ . "/../models/dbConnect.php";


function returnToLogin($message, $email = "", $role = "")
{
    $query = http_build_query([
        "error" => $message,
        "email" => $email,
        "role" => $role
    ]);

    header("Location: ../views/login.html?" . $query);
    exit;
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/login.html");
    exit;
}


$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = strtolower(trim($_POST["role"] ?? ""));


if ($email === "") {
    returnToLogin("Email cannot be empty.", $email, $role);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    returnToLogin("Enter a valid email address.", $email, $role);
}

if ($password === "") {
    returnToLogin("Password cannot be empty.", $email, $role);
}


$accountTypes = [

    "admin" => [
        "table" => "admin",
        "id" => "admin_id",
        "name" => "admin_name",
        "email" => "admin_email",
        "dashboard" => "../views/Admin/admin_dashboard.php"
    ],

    "customer" => [
        "table" => "customer",
        "id" => "customer_id",
        "name" => "customer_name",
        "email" => "customer_email",
        "dashboard" => "../views/customer/customer_dashboard.php"
    ],

    "staff" => [
        "table" => "staff",
        "id" => "staff_id",
        "name" => "staff_name",
        "email" => "staff_email",
        "dashboard" => "../views/staff/staff_dashboard.php"
    ]

];


if (!isset($accountTypes[$role])) {
    returnToLogin("Please select a valid user category.", $email, $role);
}


$config = $accountTypes[$role];

$table = $config["table"];
$idColumn = $config["id"];
$nameColumn = $config["name"];
$emailColumn = $config["email"];


// Find the account in the selected category.
$sql = "SELECT
            $idColumn AS account_id,
            $nameColumn AS account_name,
            $emailColumn AS account_email,
            password,
            status
        FROM $table
        WHERE $emailColumn = ?
        LIMIT 1";


$stmt = $conn->prepare($sql);

if (!$stmt) {
    returnToLogin("Unable to process your login right now.", $email, $role);
}


$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$account = $result->fetch_assoc();

$stmt->close();


if (
    !$account ||
    strtolower(trim((string)$account["status"])) !== "active"
) {
    returnToLogin("Invalid email or password, or your account is inactive.", $email, $role);
}


// Verify the account password.
$storedPassword = (string)$account["password"];

$passwordCorrect = password_verify($password, $storedPassword);


// Support older plain-text passwords and upgrade them after login.
$passwordInfo = password_get_info($storedPassword);
$isAlreadyHashed = ($passwordInfo["algo"] !== null);

if (
    !$passwordCorrect &&
    !$isAlreadyHashed &&
    $storedPassword !== "" &&
    hash_equals($storedPassword, $password)
) {

    $passwordCorrect = true;

    $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);

    $updateSql = "UPDATE $table
                  SET password = ?
                  WHERE $idColumn = ?";

    $updateStmt = $conn->prepare($updateSql);

    if ($updateStmt) {

        $updateStmt->bind_param(
            "si",
            $newPasswordHash,
            $account["account_id"]
        );

        $updateStmt->execute();
        $updateStmt->close();

    }
}


if (!$passwordCorrect) {
    returnToLogin("Invalid email or password.", $email, $role);
}


// Start a fresh authenticated session.
session_regenerate_id(true);


// Remove any previous role-specific authentication.
unset(
    $_SESSION["admin_id"],
    $_SESSION["admin_name"],
    $_SESSION["admin_email"],
    $_SESSION["staff_id"],
    $_SESSION["staff_name"],
    $_SESSION["staff_email"],
    $_SESSION["customer_id"],
    $_SESSION["customer_name"],
    $_SESSION["customer_email"]
);


$_SESSION["user_role"] = $role;


// Set the appropriate session variables.
if ($role === "admin") {

    $_SESSION["admin_id"] = $account["account_id"];
    $_SESSION["admin_name"] = $account["account_name"];
    $_SESSION["admin_email"] = $account["account_email"];

} elseif ($role === "staff") {

    $_SESSION["staff_id"] = $account["account_id"];
    $_SESSION["staff_name"] = $account["account_name"];
    $_SESSION["staff_email"] = $account["account_email"];

} elseif ($role === "customer") {

    $_SESSION["customer_id"] = $account["account_id"];
    $_SESSION["customer_name"] = $account["account_name"];
    $_SESSION["customer_email"] = $account["account_email"];

}


// Redirect according to the selected role.
header("Location: " . $config["dashboard"]);
exit;

?>