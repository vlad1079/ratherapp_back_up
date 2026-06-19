<?php

session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";

    $hash = '$2y$10$TCjtZ7j8mKSFA5OwbN5tIe90HfPBmdtV8FU7eCGOpORi2LtCnHlVC';

    if (password_verify($password, $hash)) {

        session_regenerate_id(true);

        $_SESSION["admin"] = true;

        header("Location: admin_messages.php");
        exit;
    } else {

        $error = "Wrong password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
</head>

<body>

    <h1>Admin Login</h1>

    <form method="post">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="color:red;"><?= $error ?></p>

</body>

</html>