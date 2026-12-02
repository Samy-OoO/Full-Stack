<?php
	function format_price($price) {
		return "Rs. $price";
	}

	function getProductsUnderPrice($products, $max) {
		return array_filter(
			$products, 
			fn($prod) => $prod["price"] < $max
		);
	}
?>