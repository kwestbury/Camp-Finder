
<?php
require_once("functions.php");

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["member_name"];
$email = $_SESSION["member_email"];
$experience = $_COOKIE["campExperience"] ?? "Not selected";
$activities = getActivities();

$reservations = readData("reservations.json");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Members - Camp Finder</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Your Member Area</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
    <a href="logout.php">Logout</a>
</nav>

<main>
    <h2>Welcome, <?php echo displayText($name); ?>!</h2>

    <p>
        Welcome to your Camp Finder membership page.
        This area allows registered members to view
        their account information and explore camping activities.
    </p>

    <p>
        Camp Finder was created for people who enjoy camping
        or want to learn more about outdoor adventures.
        Members can explore fictional campsites and submit
        simulated reservation requests.
    </p>

    <p>
        Below you can review your camping experience preference,
        explore activities, and see reservation requests
        associated with your membership email.
    </p>

    <h3>Your Membership Information</h3>

    <p><strong>Name:</strong> <?php echo displayText($name); ?></p>
    <p><strong>Email:</strong> <?php echo displayText($email); ?></p>
    <p><strong>Camping Experience:</strong>
        <?php echo displayText($experience); ?>
    </p>

    <h3>Camping Activities</h3>

    <ul>
        <?php foreach ($activities as $activity) : ?>
            <li><?php echo displayText($activity); ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Your Reservation Requests</h3>

    <?php
    $found = false;

    foreach ($reservations as $reservation) :
        if (strtolower($reservation["email"]) == $email) :
            $found = true;
    ?>
        <div class="message">
            <strong>
                <?php echo displayText($reservation["campsiteName"]); ?>
            </strong>

            <p>
                Arrival:
                <?php echo displayText($reservation["arrival"]); ?>
            </p>

            <p>
                Departure:
                <?php echo displayText($reservation["departure"]); ?>
            </p>

            <p>
                Guests:
                <?php echo displayText($reservation["guests"]); ?>
            </p>

            <p>Status: Simulated Request</p>
        </div>

    <?php
        endif;
    endforeach;

    if (!$found) :
    ?>
        <p>You have not submitted any reservation requests yet.</p>
    <?php endif; ?>

    <p><a href="campsites.php">Explore Campsites</a></p>
    <p><a href="logout.php">Log Out</a></p>

</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
