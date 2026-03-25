<?php
require_once "db.php";
require_once "functions.php";
require_once "ContactInformation.php";

$location = "Rivne, Ukraine";

$contact = null;
$errorMessage = "";
$successMessage = "";
$averageLength = null;

$name = "";
$email = "";
$birthDate = "";
$message = "";

$focusFirstField = false;

// GET: кількість будинків
$housesToShow = 3;

if (isset($_GET['houses'])) {
    $housesToShow = (int)$_GET['houses'];
}

if ($housesToShow < 3) {
    $housesToShow = 3;
}

// POST: обробка форми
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
                $errorMessage = "Помилка збереження в БД: " . mysqli_error($conn);
            }
        }
    }
}

$housesResult = getHousesFromDatabase($conn, $housesToShow);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Real Estate</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Real Estate Website</h1>

<?php echo getAboutBlock(); ?>

<h2>Available Houses</h2>

<div class="houses">
<?php
if ($housesResult && mysqli_num_rows($housesResult) > 0) {
    while ($house = mysqli_fetch_assoc($housesResult)) {

        $discount = getDiscount();

        echo "<div class='house'>";
        echo "<img src='{$house['image']}' width='250'>";
        echo "<h3>{$house['name']}</h3>";
        echo "<p>Address: {$house['address']}</p>";
        echo "<p>Bedrooms: {$house['bedrooms']}</p>";
        echo "<p>Bathrooms: {$house['bathrooms']}</p>";
        echo "<p>Phone: {$house['phone']}</p>";

        if ($discount > 0) {
            $newPrice = $house['price'] - ($house['price'] * $discount / 100);
            echo "<p class='old-price'>$ {$house['price']}</p>";
            echo "<p class='new-price'>$ " . round($newPrice, 2) . " (-$discount%)</p>";
        } else {
            echo "<p>$ {$house['price']}</p>";
        }

        echo "</div>";
    }
} else {
    echo "<p>Будинки не знайдено.</p>";
}
?>
</div>

<br>

<a href="?houses=<?php echo $housesToShow + 3; ?>">
    <button type="button">Показати більше</button>
</a>

<a href="?houses=<?php echo max(3, $housesToShow - 3); ?>">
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