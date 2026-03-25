<?php

function getAboutBlock() {
    return "
    <section class='about'>
        <h2>About Us</h2>
        <p>We are a real estate company helping people find their dream homes.</p>
        <p>Our houses are located in the best areas and have great prices.</p>
    </section>
    ";
}

function getDiscount() {
    return rand(0, 30);
}

function validateEmail($email) {
    return preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $email);
}

function validateBirthDate($birthDate) {
    if (empty($birthDate)) {
        return false;
    }

    $today = date("Y-m-d");
    return $birthDate <= $today;
}

function getAverageLength($data) {
    $totalLength = 0;
    $count = 0;

    foreach ($data as $value) {
        $totalLength += mb_strlen(trim($value));
        $count++;
    }

    if ($count == 0) {
        return 0;
    }

    return round($totalLength / $count, 2);
}

function saveContactToDatabase($conn, $name, $email, $birthDate, $message) {
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $birthDate = mysqli_real_escape_string($conn, $birthDate);
    $message = mysqli_real_escape_string($conn, $message);

    $sql = "INSERT INTO contacts (name, email, birth_date, message)
            VALUES ('$name', '$email', '$birthDate', '$message')";

    return mysqli_query($conn, $sql);
}

function getHousesFromDatabase($conn, $limit = 3) {
    $limit = (int)$limit;

    if ($limit < 3) {
        $limit = 3;
    }

    $sql = "SELECT * FROM houses LIMIT $limit";
    return mysqli_query($conn, $sql);
}

?>