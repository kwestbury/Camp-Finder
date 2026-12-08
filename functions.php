
<?php
session_start();

function cleanInput($data) {
    return trim($data);
}

function displayText($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function getCampsites() {
    return [
        1 => [
            "name" => "Pine Valley Campground",
            "location" => "Blue Ridge, Georgia",
            "price" => 35,
            "capacity" => 4,
            "description" => "A quiet campsite surrounded by pine trees.",
            "amenities" => ["Fire Pit", "Picnic Table", "Hiking Trails"]
        ],
        2 => [
            "name" => "Lakeview Camping",
            "location" => "Lake Lanier, Georgia",
            "price" => 45,
            "capacity" => 6,
            "description" => "A peaceful campground overlooking the lake.",
            "amenities" => ["Fishing", "Restrooms", "Picnic Area"]
        ],
        3 => [
            "name" => "Mountain Creek Camp",
            "location" => "Helen, Georgia",
            "price" => 40,
            "capacity" => 5,
            "description" => "A relaxing mountain campsite near a creek.",
            "amenities" => ["Creek Access", "Fire Pit", "Nature Trails"]
        ]
    ];
}

function getCampsite($id) {
    $campsites = getCampsites();

    if (isset($campsites[$id])) {
        return $campsites[$id];
    }

    return null;
}

function validateReservation($name, $email, $arrival, $departure, $guests, $capacity) {
    $errors = [];

    if ($name == "" || $email == "" || $arrival == "" || $departure == "") {
        $errors[] = "Please complete all required fields.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($arrival != "" && $departure != "") {
        $start = DateTime::createFromFormat("!Y-m-d", $arrival);
        $end = DateTime::createFromFormat("!Y-m-d", $departure);
        $today = new DateTime("today");

        if (!$start || !$end ||
            $start->format("Y-m-d") != $arrival ||
            $end->format("Y-m-d") != $departure) {
            $errors[] = "Please enter valid dates.";
        } elseif ($start < $today || $end <= $start) {
            $errors[] = "Departure must be after arrival, and arrival cannot be in the past.";
        }
    }

    if (filter_var($guests, FILTER_VALIDATE_INT) === false ||
        $guests < 1 || $guests > $capacity) {
        $errors[] = "Please enter a valid number of guests within the campsite capacity.";
    }

    return $errors;
}

function getDataFile($filename) {
    return __DIR__ . "/data/" . $filename;
}

function readData($filename) {
    $path = getDataFile($filename);

    if (!file_exists($path)) {
        return [];
    }

    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function saveData($filename, $data) {
    $path = getDataFile($filename);

    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0700, true);
    }

    return file_put_contents(
        $path,
        json_encode($data, JSON_PRETTY_PRINT),
        LOCK_EX
    ) !== false;
}

function isLoggedIn() {
    return isset($_SESSION["member_email"]);
}


function getActivities() {
    return [
        "Hiking",
        "Campfire Cooking",
        "Fishing",
        "Tent Camping",
        "Nature Photography"
    ];
}

?>
