<?php

require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$message = trim($_POST["message"] ?? "");
$website = trim($_POST["website"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
    exit;
}

if ($website !== "") {
    exit;
}

if ($name === "" || $email === "" || $message === "") {
    echo "Please fill in all required fields.";
    exit;
}

$stmt = mysqli_prepare(
    $connect,
    "INSERT INTO messages (name, email, phone, message) VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $message);
if (mysqli_stmt_execute($stmt)) {

    echo "Thank you! Your message has been saved.";
} else {

    echo "Error while saving message.";
}