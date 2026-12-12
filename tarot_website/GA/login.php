<?php

session_start();

require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    $dbPassword = $_POST["dbpassword"] ?? "";

    // Search for the username
    $sql = "SELECT user_id, username, password_hash
            FROM users
            WHERE username = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $stmt->bind_result(
        $id,
        $dbUsername,
        $dbPassword
    );

    if (
        $stmt->fetch() &&
        password_verify($password, $dbPassword)
    ) {

        // Login successful
        session_regenerate_id(true);

        $_SESSION["user_id"] = $id;
        $_SESSION["username"] = $dbUsername;


        sleep(1);
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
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
                    <h1>User Login</h1>

                    <form method="POST">
                        <div class="full-width">
                            Username:
                            <input type="text" name="username" class="font-for-prompts" maxlength="50" required>

                            <br>
                        </div>

                        <div class="full-width">
                            Password:
                            <input type="password" name="password" class="font-for-prompts" required>

                            <br>
                        </div>

                        <div class="form-action">
                            <button type="submit" class="btn font-2">Login</button>
                            <a class="redirect" href="register.php">Register</a>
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