<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php require_once 'functions.php'; ?>


    <h2>Exercise 1:<h2>
    <?php
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo "<h3>Categories: </h3>";
        echo "<p>";
        foreach($categories as $device) {
        	echo "$device | ";
        }
        echo "</p>";
    ?>
    <br>

    <h2>Exercise 2:<h2>
    <?php
        $product = [
		    "name" => "Wireless Mouse",
		    "price" => 850,
		    "stock" => 12
		];
		echo "<h3>Product: </h3>";
		echo "<p>";
		foreach($product as $key => $value) {
			echo "$key: $value <br>";
		}
		echo "</p>";
    ?>
    <br>
	
	<h2>Exercise 3 & 4:</h2>
	<?php
		$products = [
		    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
		    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
		    ["id"=>103, "name"=>"Mechanical Keyboard", "category"=>"Electronics", "price"=>2500, "stock"=>8],
		    ["id"=>104, "name"=>"Laptop Stand", "category"=>"Accessories", "price"=>1200, "stock"=>15],
		    ["id"=>105, "name"=>"USB Flash Drive", "category"=>"Storage", "price"=>650, "stock"=>30]
		];
		$i = 1;

		foreach($products as $product) {
			echo "<h3>Product $i: </h3>";
			$i++;
			foreach($product as $key => $value) {
				echo "$key: $value <br>";
			}
		}
	?>
	<br>

	<h2>Exercise 5: </h2>
	<?php
		$filtered = array_filter(
			$products, 
			fn($product) => $product["price"] > 500
		);
		$i = 1;

		echo "<p>";
		foreach ($filtered as $product) {
			echo "<h3>Filtered Product $i: </h3>";
			foreach($product as $key => $value) {
			    echo "$i. \n $key: $value <br>";
			}
			$i++;
		}
		echo "</p>";
	?>
	<br>

	<h2>Exercise 6: </h2>
	<?php
		$filtered = array_filter(
			$products, 
			fn($product) => $product["stock"] < 10
		);
		$i = 1;

		echo "<p>";
		foreach ($filtered as $product) {
			echo "<h3>Low Stock Product $i: </h3>";
			foreach($product as $key => $value) {
			    echo "$i. \n $key: $value <br>";
			}
			$i++;
		}
		echo "</p>";
	?>
	<br>


	<h2>Exercise 7: </h2>
	<?php
		$mapped = array_map(
			fn($product) => $product["name"], 
			$products
		);
		$i = 1;

		echo "<p>";
		foreach ($mapped as $product) {
			echo "Product $i: $product <br>";
			$i++;		
		}
		echo "</p>";
	?>
	<br>


	<h2>Exercise 8: </h2>
	<?php
		$mapped = array_map(
			fn($product) => [$product["name"], $product["price"]], 
			$products
		);
		
		echo "<h3>Products and prices: </h3>";
		echo "<p>";
		foreach ($mapped as $product) {
			echo "$product[0] - ", format_price($product[1]), "<br>";
			$i++;		
		}
		echo "</p>";
	?>
	<br>


	<h2>Exercise 9: </h2>
	<?php
		$reduced = array_reduce(
			$products, 
			fn($sum, $product) => $sum + $product["stock"] * $product["price"]
		);
		
		echo "<p>Total: ", format_price($reduced), "</p>"
	?>
	<br>


	<h2>Exercise 10: </h2>
	<?php
		$reduced = array_reduce(
			$products, 
			fn($sum, $product) => $sum + ($product["stock"] > 0 ? 1 : 0)
		);
		
		echo "<p>Stock value > 0: $reduced products</p>"
	?>
	<br>


	<h2>Exercise 11: </h2>
	<?php
		$reversed = array_reverse($products);
		$i = 1;

		echo "<h3>Reversed products: </h3>";
		foreach($reversed as $product) {
			echo "<h4>Product $i: </h4>";
			$i++;
			foreach($product as $key => $value) {
				echo "$key: $value <br>";
			}
		}		
	?>
	<br>


	<h2>Exercise 12: </h2>
	<?php
		$p = 850;
		echo "<h3>Price $p formatted: </h3>", "<p>", format_price($p), "</p>"	
	?>
	<br>


	<h2>Exercise 13: </h2>
	<?php
		$maxPrice = 1000;
		echo "<h3>Products below the price of $maxPrice:</h3>";
		echo "<p>";
		$productsUnderPrice = getProductsUnderPrice($products, $maxPrice);
		foreach ($productsUnderPrice as $product) {
			echo $product["name"], "<br>";
		}
		echo "</p>";
	?>
	<br>
</body>
</html>