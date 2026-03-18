<?php
require_once 'ContactInformation.php';
require_once 'functions.php';

// --- GET логіка ---
$housesCount = 3;

if (isset($_GET['houses'])) {
    $housesCount = $_GET['houses'] + 3;
}

$houses = getHouses($housesCount);

// --- POST логіка ---
$contact = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contact = new ContactInformation(
        $_POST['name'],
        $_POST['email'],
        $_POST['message']
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Real Estate</title>
</head>
<body>

<h1>Real Estate</h1>

<h2>Houses</h2>

<?php foreach ($houses as $house): ?>
    <div style="border:1px solid black; margin:10px; padding:10px;">
        <h3><?= $house['title'] ?></h3>
        <p>Price: <?= $house['price'] ?></p>
    </div>
<?php endforeach; ?>

<a href="?houses=<?= $housesCount ?>">
    <button>Показати більше</button>
</a>

<hr>

<h2>Contact Me</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <textarea name="message" placeholder="Message" required></textarea><br><br>
    
    <button type="submit">Send</button>
</form>

<?php if ($contact): ?>
    <h3>Submitted Data:</h3>
    <pre>
<?php print_r($contact); ?>
    </pre>
<?php endif; ?>

</body>
</html>