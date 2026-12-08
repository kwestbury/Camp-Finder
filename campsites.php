
<?php
require_once("functions.php");

$campsites = getCampsites();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campsites - Camp Finder</title>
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
</nav>

<main>
    <h2>Explore Our Campsites</h2>

    <p>
        Camp Finder helps beginner and experienced campers
        explore different camping locations throughout Georgia.
        Our website makes it easy to compare campsites and
        find one that fits your needs.
    </p>

    <p>
        Each campsite includes information about its location,
        nightly price, guest capacity, and available amenities.
        This information can help campers prepare for their
        next outdoor adventure.
    </p>

    <p>
        All campsites listed on this website are fictional
        examples created for a school project. Reservation
        requests are simulated and do not create real bookings
        or require payments.
    </p>

    <h2>Available Campsites</h2>

    <?php foreach ($campsites as $id => $camp) : ?>

        <div class="message">
            <h3><?php echo displayText($camp["name"]); ?></h3>

            <p>
                <strong>Location:</strong>
                <?php echo displayText($camp["location"]); ?>
            </p>

            <p>
                <strong>Price:</strong>
                $<?php echo $camp["price"]; ?> per night
            </p>

            <p>
                <strong>Maximum Guests:</strong>
                <?php echo $camp["capacity"]; ?>
            </p>

            <p><?php echo displayText($camp["description"]); ?></p>

            <h3>Amenities</h3>
            <ul>
                <?php foreach ($camp["amenities"] as $amenity) : ?>
                    <li><?php echo displayText($amenity); ?></li>
                <?php endforeach; ?>
            </ul>

            <p>
                <a href="details.php?id=<?php echo $id; ?>">
                    View Campsite Details
                </a>
            </p>
        </div>

    <?php endforeach; ?>

</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>
