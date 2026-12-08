
<?php
require_once("functions.php");

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = cleanInput($_POST["firstName"] ?? "");
    $lastName = cleanInput($_POST["lastName"] ?? "");
    $email = strtolower(cleanInput($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $experience = cleanInput($_POST["experience"] ?? "");

    if ($firstName == "" || $lastName == "" ||
        $email == "" || $password == "") {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif (!in_array($experience, ["Beginner", "Intermediate", "Experienced"], true)) {
        $error = "Please select a valid experience level.";
    } else {
        $members = readData("members.json");
        $exists = false;

        foreach ($members as $member) {
            if ($member["email"] == $email) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "An account with this email already exists.";
        } else {
            $members[] = [
                "firstName" => $firstName,
                "lastName" => $lastName,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT),
                "experience" => $experience
            ];

            if (saveData("members.json", $members)) {
                setcookie("campExperience", $experience, [
                    "expires" => time() + 86400 * 30,
                    "path" => "/",
                    "samesite" => "Lax"
                ]);

                $message = "Membership created successfully! You can now log in.";
            } else {
                $error = "Unable to save your membership. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Camp Finder</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Join Our Camping Community</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
</nav>

<main>
    <h2>Become a Member</h2>

    <p>
        Camp Finder is a membership website for beginner and
        experienced campers who want to explore camping options
        and learn more about outdoor adventures.
    </p>

    <p>
        Creating an account allows you to log in and access
        your member page. You can also browse fictional
        campsites and submit simulated reservation requests.
    </p>

    <p>
        Complete the form below to create your membership.
        Your password is stored securely using password hashing,
        and your camping experience preference is remembered
        using a cookie.
    </p>

    <?php if ($message != "") : ?>
        <div class="message">
            <?php echo displayText($message); ?>
            <p><a href="login.php">Go to Login</a></p>
        </div>
    <?php endif; ?>

    <?php if ($error != "") : ?>
        <p class="error"><?php echo displayText($error); ?></p>
    <?php endif; ?>

    <form method="post" action="signup.php">

        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" required>

        <label for="lastName">Last Name:</label>
        <input type="text" id="lastName" name="lastName" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password"
               minlength="8" required>

        <label for="experience">Camping Experience:</label>
        <select id="experience" name="experience">
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Experienced">Experienced</option>
        </select>

        <button type="submit">Create Membership</button>
    </form>
</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
