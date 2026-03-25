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

    return $count > 0 ? round($totalLength / $count, 2) : 0;
}

function saveContactToDatabase($conn, $name, $email, $birthDate, $message) {
    $stmt = mysqli_prepare($conn, "INSERT INTO contacts (name, email, birth_date, message) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $birthDate, $message);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

function getCategories($conn) {
    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
    $categories = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }

    return $categories;
}

function getFeaturedHouses($conn) {
    $sql = "SELECT houses.*, categories.name AS category_name
            FROM houses
            LEFT JOIN categories ON houses.category_id = categories.id
            WHERE houses.is_featured = 1
            ORDER BY houses.id DESC";
    return mysqli_query($conn, $sql);
}

function getFilteredHouses($conn, $limit, $searchName, $minPrice, $maxPrice, $categoryId) {
    $limit = (int)$limit;
    if ($limit < 3) {
        $limit = 3;
    }

    $where = [];
    $where[] = "1=1";

    if ($searchName !== "") {
        $searchName = mysqli_real_escape_string($conn, $searchName);
        $where[] = "houses.name LIKE '%$searchName%'";
    }

    if ($minPrice !== "") {
        $minPrice = (float)$minPrice;
        $where[] = "houses.price >= $minPrice";
    }

    if ($maxPrice !== "") {
        $maxPrice = (float)$maxPrice;
        $where[] = "houses.price <= $maxPrice";
    }

    if ($categoryId !== "") {
        $categoryId = (int)$categoryId;
        $where[] = "houses.category_id = $categoryId";
    }

    $whereSql = implode(" AND ", $where);

    $sql = "SELECT houses.*, categories.name AS category_name
            FROM houses
            LEFT JOIN categories ON houses.category_id = categories.id
            WHERE $whereSql
            ORDER BY houses.id DESC
            LIMIT $limit";

    return mysqli_query($conn, $sql);
}

function hasUserLikedHouse($houseId) {
    return isset($_COOKIE["liked_house_" . $houseId]);
}

function likeHouse($conn, $houseId) {
    $houseId = (int)$houseId;

    if (!hasUserLikedHouse($houseId)) {
        mysqli_query($conn, "UPDATE houses SET likes = likes + 1 WHERE id = $houseId");
        setcookie("liked_house_" . $houseId, "1", time() + (365 * 24 * 60 * 60), "/");
    }
}

function getSoldHousesByDateRange($conn, $startDate, $endDate) {
    $startDate = mysqli_real_escape_string($conn, $startDate);
    $endDate = mysqli_real_escape_string($conn, $endDate);

    $sql = "SELECT houses.*, categories.name AS category_name
            FROM houses
            LEFT JOIN categories ON houses.category_id = categories.id
            WHERE houses.sold = 1
              AND DATE(houses.sold_at) BETWEEN '$startDate' AND '$endDate'
            ORDER BY houses.sold_at ASC";

    return mysqli_query($conn, $sql);
}

function outputSoldHousesCsv($conn, $startDate, $endDate) {
    $result = getSoldHousesByDateRange($conn, $startDate, $endDate);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=sold_houses_report.csv');

    $output = fopen('php://output', 'w');

    fputcsv($output, ['ID', 'Name', 'Category', 'Price', 'Address', 'Phone', 'Sold At']);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['category_name'],
                $row['price'],
                $row['address'],
                $row['phone'],
                $row['sold_at']
            ]);
        }
    }

    fclose($output);
    exit;
}
?>