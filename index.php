index.php

<?php
require 'connect.php';

// INSERT SECTION
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $exam_hotels = $_POST['exam_hotels'];
    $price = $_POST['price'];
    $city_id = $_POST['city_id'];

    $sql = "INSERT INTO exam_hotels (exam_hotels, price,city_id) VALUES (?, ?,?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$exam_hotels, $price,$city_id]);

    header("Location: index.php");
    exit;
}



?>

<!DOCTYPE html>
<html>
<head>
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Hotels</h1>

<!-- HTML FORM -->
<form method="POST">

    <label for="hotel_name">Hotel:</label>
    <input type="text" id="hotel_name" name="hotel_name" required>

    <br><br>

    <label for="price">Price:</label>
    <input type="number" id="price" name="price" required>



    <label for="city_id">City:</label>
    <input type="id" id="city_id" name="city_id"  required>

    <button type="submit">exam_hotels</button>

</form>



<?php
foreach ($hotels as $hotel) {
   

   

    echo '<h3>' . htmlspecialchars($hotel['hotel_name']) . '</h3>';

    echo '<p>Price: ' . htmlspecialchars($hotel['price']) . '</p>';

    echo '<p>city_id: ' . htmlspecialchars($hotel['city_id']) . '</p>';

    echo '</div>';

}
echo '</div>';
?>

</body>
</html>