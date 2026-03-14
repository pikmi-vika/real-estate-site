<?php
require_once "functions.php";
require_once "House.php";
require_once "data/houses.php";

$location = "Lviv, Ukraine";
?>

<!DOCTYPE html>
<html>
<head>
<title>Real Estate</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Real Estate Website</h1>

<!-- ABOUT BLOCK FROM PHP -->
<?php
echo getAboutBlock();
?>

<h2>Available Houses</h2>

<div class="houses">

<?php
foreach($houses as $house){

$discount = getDiscount();

echo "<div class='house'>";
echo "<img src='{$house->image}' width='250'>";
echo "<h3>{$house->name}</h3>";
echo "<p>Address: {$house->address}</p>";
echo "<p>Bedrooms: {$house->bedrooms}</p>";
echo "<p>Bathrooms: {$house->bathrooms}</p>";
echo "<p>Phone: {$house->phone}</p>";

if($discount > 0){

$newPrice = $house->price - ($house->price * $discount / 100);

echo "<p class='old-price'>$ {$house->price}</p>";
echo "<p class='new-price'>$ $newPrice (-$discount%)</p>";

}else{

echo "<p>$ {$house->price}</p>";

}

echo "</div>";
}
?>

</div>

<footer>

<div class="footer-left">
<?php echo $location; ?>
</div>

<div class="footer-right">
© <?php echo date("Y"); ?>
</div>

</footer>

</body>
</html>