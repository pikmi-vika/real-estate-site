<?php
require_once "db.php";
require_once "functions.php";
require_once "ContactInformation.php";

$location = "Lviv, Ukraine";

$contact = null;
$errorMessage = "";
$successMessage = "";
$averageLength = null;

$name = "";
$email = "";
$birthDate = "";
$message = "";

$focusFirstField = false;

// лайк
if (isset($_GET['like'])) {
    $houseId = (int)$_GET['like'];
    likeHouse($conn, $houseId);

    $queryParams = $_GET;
    unset($queryParams['like']);
    $redirectUrl = "index.php";

    if (!empty($queryParams)) {
        $redirectUrl .= "?" . http_build_query($queryParams);
    }

    header("Location: " . $redirectUrl);
    exit;
}

// звіт CSV
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["download_report"])) {
    $reportStart = $_POST["report_start"];
    $reportEnd = $_POST["report_end"];

    if (!empty($reportStart) && !empty($reportEnd)) {
        outputSoldHousesCsv($conn, $reportStart, $reportEnd);
    }
}

// фільтри
$housesToShow = isset($_GET['houses']) ? (int)$_GET['houses'] : 3;
if ($housesToShow < 3) {
    $housesToShow = 3;
}

$searchName = isset($_GET['search_name']) ? trim($_GET['search_name']) : "";
$minPrice = isset($_GET['min_price']) ? $_GET['min_price'] : "";
$maxPrice = isset($_GET['max_price']) ? $_GET['max_price'] : "";
$categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : "";

$categories = getCategories($conn);
$featuredHouses = getFeaturedHouses($conn);
$housesResult = getFilteredHouses($conn, $housesToShow, $searchName, $minPrice, $maxPrice, $categoryId);

// contact form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["clear_form"])) {
        $name = "";
        $email = "";
        $birthDate = "";
        $message = "";
        $contact = null;
        $averageLength = null;
        $errorMessage = "";
        $successMessage = "Форму очищено.";
        $focusFirstField = true;
    }

    if (isset($_POST["submit_form"])) {
        $name = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $birthDate = trim($_POST["birth_date"]);
        $message = trim($_POST["message"]);

        if (!validateEmail($email)) {
            $errorMessage = "Некоректна електронна адреса.";
        } elseif (!validateBirthDate($birthDate)) {
            $errorMessage = "Дата народження не може перевищувати поточну дату.";
        } else {
            $contact = new ContactInformation($name, $email, $birthDate, $message);

            $averageLength = getAverageLength([
                $name,
                $email,
                $birthDate,
                $message
            ]);

            if (saveContactToDatabase($conn, $name, $email, $birthDate, $message)) {
                $successMessage = "Дані успішно збережено в базу даних.";
            } else {
                $errorMessage = "Помилка збереження в БД.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Real Estate</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<h1>Real Estate Website</h1>

<?php echo getAboutBlock(); ?>

<section class="my-10">
    <h2 class="text-3xl font-bold mb-4">Featured Houses Slider</h2>

    <div class="flex gap-6 overflow-x-auto pb-4">
        <?php if ($featuredHouses && mysqli_num_rows($featuredHouses) > 0): ?>
            <?php while ($featured = mysqli_fetch_assoc($featuredHouses)): ?>
                <div class="min-w-[320px] bg-white rounded-2xl shadow-lg p-4 border border-gray-200">
                    <img src="<?php echo $featured['image']; ?>" class="w-full h-52 object-cover rounded-xl mb-4">
                    <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($featured['name']); ?></h3>
                    <p class="text-gray-600 mb-1"><?php echo htmlspecialchars($featured['address']); ?></p>
                    <p class="text-sm text-blue-600 font-semibold mb-1">
                        Category: <?php echo htmlspecialchars($featured['category_name']); ?>
                    </p>
                    <p class="text-lg font-bold text-green-700">$ <?php echo $featured['price']; ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Немає будинків для слайдера.</p>
        <?php endif; ?>
    </div>
</section>

<h2>Filter Houses</h2>

<form method="GET" class="mb-8">
    <input type="hidden" name="houses" value="<?php echo $housesToShow; ?>">

    <input
        type="text"
        name="search_name"
        placeholder="Search by name"
        value="<?php echo htmlspecialchars($searchName); ?>"
    ><br><br>

    <label>Min Price:</label>
    <input
        type="range"
        name="min_price"
        min="50000"
        max="350000"
        step="5000"
        value="<?php echo $minPrice !== '' ? htmlspecialchars($minPrice) : 50000; ?>"
        oninput="document.getElementById('minPriceValue').innerText = this.value"
    >
    <span id="minPriceValue"><?php echo $minPrice !== '' ? htmlspecialchars($minPrice) : 50000; ?></span>
    <br><br>

    <label>Max Price:</label>
    <input
        type="range"
        name="max_price"
        min="50000"
        max="350000"
        step="5000"
        value="<?php echo $maxPrice !== '' ? htmlspecialchars($maxPrice) : 350000; ?>"
        oninput="document.getElementById('maxPriceValue').innerText = this.value"
    >
    <span id="maxPriceValue"><?php echo $maxPrice !== '' ? htmlspecialchars($maxPrice) : 350000; ?></span>
    <br><br>

    <select name="category_id">
        <option value="">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo $category['id']; ?>" <?php echo ($categoryId == $category['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit">Apply Filters</button>
</form>

<h2>Available Houses</h2>

<div class="houses">
<?php
if ($housesResult && mysqli_num_rows($housesResult) > 0) {
    while ($house = mysqli_fetch_assoc($housesResult)) {

        $discount = getDiscount();

        echo "<div class='house'>";
        echo "<img src='{$house['image']}' width='250'>";
        echo "<h3>{$house['name']}</h3>";
        echo "<p>Category: " . htmlspecialchars($house['category_name']) . "</p>";
        echo "<p>Address: {$house['address']}</p>";
        echo "<p>Bedrooms: {$house['bedrooms']}</p>";
        echo "<p>Bathrooms: {$house['bathrooms']}</p>";
        echo "<p>Phone: {$house['phone']}</p>";
        echo "<p>Likes: {$house['likes']}</p>";

        if ($house['sold']) {
            echo "<p style='color:red; font-weight:bold;'>Продано</p>";
            echo "<p>Sold at: {$house['sold_at']}</p>";
        }

        if ($discount > 0) {
            $newPrice = $house['price'] - ($house['price'] * $discount / 100);
            echo "<p class='old-price'>$ {$house['price']}</p>";
            echo "<p class='new-price'>$ " . round($newPrice, 2) . " (-$discount%)</p>";
        } else {
            echo "<p>$ {$house['price']}</p>";
        }

        if (!hasUserLikedHouse($house['id'])) {
            $likeUrl = "index.php?like=" . $house['id']
                . "&houses=" . $housesToShow
                . "&search_name=" . urlencode($searchName)
                . "&min_price=" . urlencode($minPrice)
                . "&max_price=" . urlencode($maxPrice)
                . "&category_id=" . urlencode($categoryId);

            echo "<a href='$likeUrl'><button type='button'>Like</button></a>";
        } else {
            echo "<button type='button' disabled>You liked this house</button>";
        }

        echo "</div>";
    }
} else {
    echo "<p>Будинки не знайдено.</p>";
}
?>
</div>

<br>

<a href="?<?php echo http_build_query([
    'houses' => $housesToShow + 3,
    'search_name' => $searchName,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'category_id' => $categoryId
]); ?>">
    <button type="button">Показати більше</button>
</a>

<a href="?<?php echo http_build_query([
    'houses' => max(3, $housesToShow - 3),
    'search_name' => $searchName,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'category_id' => $categoryId
]); ?>">
    <button type="button">Показати менше</button>
</a>

<hr>

<h2>Contact Me</h2>

<?php if (!empty($errorMessage)): ?>
    <p style="color:red; font-weight:bold;"><?php echo $errorMessage; ?></p>
<?php endif; ?>

<?php if (!empty($successMessage)): ?>
    <p style="color:green; font-weight:bold;"><?php echo $successMessage; ?></p>
<?php endif; ?>

<form method="POST">
    <input
        type="text"
        id="name"
        name="name"
        placeholder="Your Name"
        required
        value="<?php echo htmlspecialchars($name); ?>"
    ><br><br>

    <input
        type="text"
        name="email"
        placeholder="Your Email"
        required
        value="<?php echo htmlspecialchars($email); ?>"
    ><br><br>

    <input
        type="date"
        name="birth_date"
        required
        value="<?php echo htmlspecialchars($birthDate); ?>"
    ><br><br>

    <textarea
        name="message"
        placeholder="Your Message"
        required
    ><?php echo htmlspecialchars($message); ?></textarea><br><br>

    <button type="submit" name="submit_form">Send</button>
    <button type="submit" name="clear_form">Очистити форму</button>
</form>

<?php if ($contact): ?>
    <h3>Об'єкт ContactInformation:</h3>
    <pre><?php print_r($contact); ?></pre>

    <p><strong>Середня довжина даних у формі: <?php echo $averageLength; ?> символів</strong></p>

    <h3>Дані у вигляді таблиці:</h3>
    <?php echo $contact->toHtmlTable(); ?>
<?php endif; ?>

<hr>

<h2>Звітність</h2>

<form method="POST">
    <label>Початкова дата:</label>
    <input type="date" name="report_start" required>

    <label>Кінцева дата:</label>
    <input type="date" name="report_end" required>

    <button type="submit" name="download_report">Отримати звіт</button>
</form>

<footer>
    <div class="footer-left">
        <?php echo $location; ?>
    </div>

    <div class="footer-right">
        © <?php echo date("Y"); ?>
    </div>
</footer>

<?php if ($focusFirstField): ?>
<script>
    document.getElementById('name').focus();
</script>
<?php endif; ?>

</body>
</html>