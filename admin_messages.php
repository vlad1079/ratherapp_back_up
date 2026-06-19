<?php

session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require_once "php/connect.php";

$result = mysqli_query(
    $connect,
    "SELECT * FROM messages ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Messages</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }
    </style>

</head>

<body>

    <h1>Messages</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($message = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td><?= (int)$message['id'] ?></td>

                <td><?= htmlspecialchars($message['name']) ?></td>

                <td><?= htmlspecialchars($message['email']) ?></td>

                <td><?= htmlspecialchars($message['phone']) ?></td>

                <td><?= htmlspecialchars($message['message']) ?></td>

                <td><?= htmlspecialchars($message['created_at']) ?></td>

                <td>
                    <form method="post" action="delete_message.php"
                        onsubmit="return confirm('Delete this message?')">

                        <input type="hidden"
                            name="id"
                            value="<?= (int)$message['id'] ?>">

                        <input type="hidden"
                            name="csrf_token"
                            value="<?= $_SESSION['csrf_token'] ?>">

                        <button type="submit">Delete</button>

                    </form>
                    </td>

            </tr>

        <?php endwhile; ?>

    </table>

</body>

</html>