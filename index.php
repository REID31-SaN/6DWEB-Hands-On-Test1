<?php
    $user = "Jeorge";
    $pagbati = "Hello and Welcome ";

    
    $offer = [
        "item" =>'Carbon Splitter',
        "quantity" => 1,
        "price" => 5000,
        "discPrice" => 4500
    ];

    $reg_price = $offer ['quantity'] * $offer['price'];
    $offer_price = $offer ['quantity'] * $offer['discPrice'];

    $saving = $offer_price - $reg_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRLM CAR PARTS STORE</title>
    <link rel='stylesheet' href='styles.css'>
</head>

<body>
    <?php include 'header.php'?>

    <h1><?php echo $pagbati?> <?php echo $user?></h1>
    <p>The discounted price for the Carbon splitter is: <?php echo $offer_price;?><p>
    <p>The standard price for the carbon splitter is <?php echo $reg_price;?></p>
    <p>A Standard carbon fiber splitter is offered at PHP(5000). Only 1 product per
        customer will be sold.
    </p>
</body>
    <?php include 'footer.php'?>
</html>