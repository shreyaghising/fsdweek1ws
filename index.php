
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

    <?php
    require_once "functions.php";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    echo "<h2>Product Categories</h2>";

    foreach ($categories as $category) {
        echo $category . "<br>";
    }

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<h2>Product Details</h2>";

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Laptop", "category"=>"Laptops", "price"=>65000, "stock"=>5],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>10],
        ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>35000, "stock"=>8]
    ];

    echo "<h2>Product Catalogue</h2>";

    foreach ($products as $product) {
        echo "Product ID: " . $product["id"] . "<br>";
        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
        echo "<hr>";
    }

    echo "<h2>Products Above Rs. 500</h2>";

    $filteredProducts = array_filter($products, function($product) {
        return $product["price"] > 500;
    });

    foreach ($filteredProducts as $product) {
        echo "Name: " . $product["name"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "<hr>";
    }

    echo "<h2>Product Names</h2>";

    $productNames = array_map(function($product) {
        return $product["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }

    echo "<h2>Total Stock Value</h2>";

    $totalValue = array_reduce($products, function($total, $product) {
        return $total + ($product["price"] * $product["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalValue;

    echo "<h2>Reversed Product Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $product) {
        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
        echo "<hr>";
    }

    echo "<h2>Formatted Product Prices</h2>";

    foreach ($products as $product) {
        echo $product["name"] . " - ";
        echo formatPrice($product["price"]) . "<br>";
    }

    echo "<h2>Products Under Rs. 1000</h2>";

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $product) {
        echo "Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "<hr>";
    }

    ?>

</body>
</html>
