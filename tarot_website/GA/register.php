<?php

require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || strlen($password) < 8) {

        $message = "Enter a username and a password of at least 8 characters.";
    } else {

        // Check whether the username already exists
        $sql = "SELECT user_id FROM users WHERE username = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $message = "Username already exists.";
        } else {

            // Hash the password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert the new user
            $sql = "INSERT INTO users (username, password_hash)
                    VALUES (?, ?)";

            $insert = $conn->prepare($sql);

            $insert->bind_param(
                "ss",
                $username,
                $hashedPassword
            );

            $insert->execute();

            $message = "Registration successful! Log in to enter.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Font 1: Cinzel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&display=swap" rel="stylesheet">
    <!-- Font 2: Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
    <!-- Font 3: Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <!-- Defaults -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarot</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-default">

            <a class="title" href="index.php">Tarot Cards</a>

        </div>
    </header>

    <main>
        <div class="empty-space">
            <section class="section-space font-2">
                <div class="form-design login-form-design">
                    <h2>User</h2>
                    <h2>Registration</h2>

                    <br>

                    <form method="POST">

                        <div class="full-width">
                            Username:
                            <input type="text" name="username" class="font-for-prompts" maxlength="50" required>

                            <br>
                        </div>

                        <div class="full-width">
                            Password:
                            <input type="password" name="password" minlength="8" required>

                            <br>
                        </div>

                        <div class="form-action">
                            <button type="submit" class="btn font-2">Register</button>
                            <a class="redirect" href="login.php">Go to Login</a>
                        </div>
                    </form>

                    <p>
                        <?php
                        echo htmlspecialchars($message, ENT_QUOTES, "UTF-8");
                        ?>
                    </p>

                </div>

            </section>
        </div>

    </main>

    <footer class="site-footer">
        <div class="container">

            <p>&copy; 2026 TUNGTUNGTUNGTUNGSAHUR</p>

        </div>
    </footer>
</body>

</html>