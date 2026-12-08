
<?php
require_once("functions.php");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$camp = $id ? getCampsite($id) : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campsite Details - Camp Finder</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Explore Your Camping Options</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
</nav>

<main>
    <h2>Campsite Details</h2>

    <p>
        This page provides more information about individual
        campsites available through Camp Finder. Campers can
        review the location, price, and features before
        deciding which campsite interests them.
    </p>

    <p>
        Camp Finder is designed for both new and experienced
        campers. Our goal is to make finding a campsite simple
        by providing important information in one place.
    </p>

    <p>
        All campsites are fictional and are included for
        demonstration purposes. Any reservation requests
        submitted through this website are simulated and
        do not represent actual campsite bookings.
    </p>

    <?php if ($camp) : ?>

        <div class="message">
            <h2><?php echo displayText($camp["name"]); ?></h2>

            <p>
                <strong>Location:</strong>
                <?php echo displayText($camp["location"]); ?>
            </p>

            <p>
                <strong>Nightly Price:</strong>
                $<?php echo $camp["price"]; ?>
            </p>

            <p>
                <strong>Maximum Guests:</strong>
                <?php echo $camp["capacity"]; ?>
            </p>

            <p><?php echo displayText($camp["description"]); ?></p>

            <h3>Available Amenities</h3>

            <ul>
                <?php foreach ($camp["amenities"] as $amenity) : ?>
                    <li><?php echo displayText($amenity); ?></li>
                <?php endforeach; ?>
            </ul>

            <p>
                <a href="reservation.php?id=<?php echo $id; ?>">
                    Request a Reservation
                </a>
            </p>
        </div>

    <?php else : ?>

        <p class="error">
            Campsite not found. Please return to the
            Campsites page and select a valid campsite.
        </p>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
