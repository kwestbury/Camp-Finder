
<?php
require_once("functions.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(cleanInput($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $members = readData("members.json");

    foreach ($members as $member) {
        if ($member["email"] == $email &&
            password_verify($password, $member["password"])) {

            session_regenerate_id(true);
            $_SESSION["member_email"] = $member["email"];
            $_SESSION["member_name"] = $member["firstName"];

            header("Location: members.php");
            exit;
        }
    }

    $error = "Incorrect email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Camp Finder</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Member Login</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
</nav>

<main>
    <h2>Member Login</h2>

    <p>
        Welcome back to Camp Finder! This page allows
        registered members to access their accounts.
    </p>

    <p>
        Members can explore camping information and review
        their membership details. Our website is designed
        to make camping information easy to find.
    </p>

    <p>
        Enter the email address and password you used when
        signing up. If you have not created an account,
        visit the Sign Up page first.
    </p>

    <?php if ($error != "") : ?>
        <p class="error"><?php echo displayText($error); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
