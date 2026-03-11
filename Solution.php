<?php

class Product
{
    public $id;
    public $name;
    public $price;
    public $category;

    public function __construct($id, $name, $price, $category)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
    }

    public function display()
    {
        echo "ID: {$this->id} - {$this->name} - {$this->price}$ - {$this->category}<br>";
    }
}

class ProductService
{
    public static function filterProductsByCategory($products, $categoryName)
    {
        $filteredProducts = [];

        foreach ($products as $product) {
            if ($product->category === $categoryName) {
                $filteredProducts[] = $product;
            }
        }

        return $filteredProducts;
    }

    public static function applyDiscount($products, $percent)
    {
        foreach ($products as $product) {
            $product->price -= $product->price * ($percent / 100);
        }

        return $products;
    }
}
$products = [
    new Product(1, "Laptop", 1700, "Electronics"),
    new Product(2, "Smartphone", 2100, "Electronics"),
    new Product(3, "Ipad", 1200, "Electronics"),
    new Product(4, "TV", 2500, "Electronics"),
    new Product(5, "Camera", 1000, "Electronics"),

    new Product(6, "Shirt", 120, "Clothings"),
    new Product(7, "T-Shirt", 150, "Clothings"),
    new Product(8, "Jeans", 200, "Clothings"),
    new Product(9, "Skirt", 220, "Clothings"),
    new Product(10, "Short", 110, "Clothings"),

    new Product(11, "Sofa", 2500, "Furniture"),
    new Product(12, "Table", 2100, "Furniture"),
    new Product(13, "Bench", 1700, "Furniture"),
    new Product(14, "Bed", 3500, "Furniture"),
    new Product(15, "Desk", 2200, "Furniture"),
];

echo "<h2>Original Products</h2>";

foreach ($products as $p) {
    $p->display();
}

echo "<h2>Filtered Products (Electronics)</h2>";

$electronics = ProductService::filterProductsByCategory($products, "Electronics");

foreach ($electronics as $f) {
    $f->display();
}

echo "<h2>10% Discounted Products (Electronics)</h2>";

$electronics = ProductService::applyDiscount($electronics, 10);

foreach ($electronics as $d) {
    $d->display();
}
