
<?php
require_once("functions.php");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

$camp = $id ? getCampsite($id) : null;

$message = "";
$errors = [];

$name = "";
$email = "";
$arrival = "";
$departure = "";
$guests = 1;

if ($_SERVER["REQUEST_METHOD"] == "POST" && $camp) {

    $name = cleanInput($_POST["name"] ?? "");
    $email = cleanInput($_POST["email"] ?? "");
    $arrival = cleanInput($_POST["arrival"] ?? "");
    $departure = cleanInput($_POST["departure"] ?? "");
    $guests = $_POST["guests"] ?? "";

    $errors = validateReservation(
        $name,
        $email,
        $arrival,
        $departure,
        $guests,
        $camp["capacity"]
    );

    if (empty($errors)) {

        $reservations = readData("reservations.json");

        $reservations[] = [
            "campsiteID" => $id,
            "campsiteName" => $camp["name"],
            "name" => $name,
            "email" => $email,
            "arrival" => $arrival,
            "departure" => $departure,
            "guests" => (int)$guests,
            "submitted" => date("Y-m-d H:i:s")
        ];

        if (saveData("reservations.json", $reservations)) {
            $message = "Your simulated reservation request has been submitted successfully!";
        } else {
            $errors[] = "Unable to save your request. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Request - Camp Finder</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1>Camp Finder</h1>
    <p>Plan Your Next Camping Adventure</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="campsites.php">Campsites</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
    <a href="members.php">Members</a>
</nav>

<main>
    <h2>Request a Campsite Reservation</h2>

    <p>
        Camp Finder allows campers to submit a reservation
        request for one of our fictional campsites. This form
        collects basic information about your planned visit,
        including your name, email, dates, and number of guests.
    </p>

    <p>
        Before submitting your request, please review the
        campsite's maximum guest capacity. Your departure date
        must be later than your arrival date, and reservations
        cannot be requested for dates in the past.
    </p>

    <p>
        This is a demonstration website created for a school
        project. All reservations are simulated, no real
        campsite is reserved, and no payment information
        is collected.
    </p>

    <?php if ($camp) : ?>

        <h3>
            <?php echo displayText($camp["name"]); ?>
        </h3>

        <p>
            Maximum Guests:
            <?php echo $camp["capacity"]; ?>
        </p>

        <?php if ($message != "") : ?>
            <div class="message">
                <?php echo displayText($message); ?>
            </div>
        <?php endif; ?>

        <?php foreach ($errors as $error) : ?>
            <p class="error">
                <?php echo displayText($error); ?>
            </p>
        <?php endforeach; ?>

        <?php if ($message == "") : ?>

            <form method="post" action="reservation.php">

                <input type="hidden" name="id"
                    value="<?php echo $id; ?>">

                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name"
                    value="<?php echo displayText($name); ?>"
                    required>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email"
                    value="<?php echo displayText($email); ?>"
                    required>

                <label for="arrival">Arrival Date:</label>
                <input type="date" id="arrival" name="arrival"
                    value="<?php echo displayText($arrival); ?>"
                    required>

                <label for="departure">Departure Date:</label>
                <input type="date" id="departure" name="departure"
                    value="<?php echo displayText($departure); ?>"
                    required>

                <label for="guests">Number of Guests:</label>
                <input type="number" id="guests" name="guests"
                    min="1"
                    max="<?php echo $camp["capacity"]; ?>"
                    value="<?php echo displayText($guests); ?>"
                    required>

                <button type="submit">
                    Submit Reservation Request
                </button>

            </form>

        <?php endif; ?>

    <?php else : ?>

        <p class="error">
            Campsite not found. Please select a campsite
            from the Campsites page.
        </p>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 Camp Finder | Student Project</p>
</footer>

</body>
</html>

