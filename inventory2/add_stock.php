<?php
include "db.php";
$item = $_POST['item'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$conn->query("INSERT INTO stock (item, qty, price) VALUES ('$item', $qty, $price)");
header("Location: stock.php");
?>