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

?>