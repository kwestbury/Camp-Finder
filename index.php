
<?php
require_once("functions.php");

$activities = getActivities();
$campsites = getCampsites();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Camp Finder - Home</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Find Your Next Outdoor Adventure</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
    <?php if (isLoggedIn()) : ?>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</nav>

<main>
    <h2>Welcome to Camp Finder!</h2>

    <p>
        Camp Finder is a camping membership website designed
        for beginner and experienced campers who want to
        explore different campsites and plan outdoor adventures.
        Our goal is to make finding camping information simple
        and convenient for everyone.
    </p>

    <p>
        Visitors can browse our selection of fictional campsites
        throughout Georgia and learn about their locations,
        nightly prices, guest capacities, and amenities.
        Each campsite has its own details page so campers
        can find the information they need.
    </p>

    <p>
        Members can create an account, log in, and submit
        simulated reservation requests. Camp Finder is a
        student project, so no actual campsites are booked
        and no payments are collected through this website.
    </p>

    <h3>Explore Our Campsites</h3>

    <p>
        We currently feature <?php echo count($campsites); ?>
        fictional camping locations for visitors to explore.
        Click below to compare campsites and find one
        that interests you.
    </p>

    <p>
        <a href="campsites.php">Browse Available Campsites</a>
    </p>

    <h3>Popular Camping Activities</h3>

    <ul class="activity-list">
        <?php foreach ($activities as $activity) : ?>
            <li><?php echo displayText($activity); ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Join Camp Finder</h3>

    <p>
        Ready to get started? Create your free membership
        to explore camping opportunities and keep track
        of your simulated reservation requests.
    </p>

    <p>
        <a href="signup.php">Create Your Membership</a>
    </p>
</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
