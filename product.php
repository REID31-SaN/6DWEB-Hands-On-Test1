<?php
    $user = "Jeorge";
    $greet = "Hello";
    
    if ($user) {
       $greet .= ', ' .$user;
    }

    $product = "Carbon Fiber Splitter";
    $cost = 5000;
    $pack = 10;

    // for ($i = 1, $i <= 10, $i++){
    //     $subtotal = $cost * $pack;
    //     $discount = ($pack / 100) * 4;
    //     $totals = $pack + $cost - $discount;
    // }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Parts Catalogue</title>
    <link rel='stylesheet' href='styles.css'>
</head>
<body>
    <?php include 'header.php'?>
    <h1><?php echo $greet ?></h1>
    <h2>Welcome to car parts catalogue!<h2>
</body>
    <?php include 'footer.php'?>
</html>