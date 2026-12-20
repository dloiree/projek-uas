<?php
// order_helper.php - session-based cart and order history
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$PRODUCTS = [
    'burger' => ['name'=>'Classic Beef Burger','description'=>'Beef patty, lettuce, tomato, cheese, house sauce.','price'=>38000,'category'=>'Food','image'=>'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=80'],
    'pasta' => ['name'=>'Creamy Mushroom Pasta','description'=>'Pasta dengan saus krim, jamur, dan parmesan.','price'=>42000,'category'=>'Food','image'=>'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=700&q=80'],
    'salad' => ['name'=>'Grilled Chicken Salad','description'=>'Ayam panggang dengan sayuran segar.','price'=>35000,'category'=>'Food','image'=>'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=700&q=80'],
    'ramen' => ['name'=>'Chicken Ramen','description'=>'Kuah gurih dengan mie, ayam, dan telur.','price'=>40000,'category'=>'Food','image'=>'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=700&q=80'],
    'lychee' => ['name'=>'Iced Lychee Tea','description'=>'Teh segar dengan aroma dan rasa leci.','price'=>18000,'category'=>'Drinks','image'=>'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80'],
    'coffee' => ['name'=>'Iced Coffee','description'=>'Kopi susu dingin dengan rasa seimbang.','price'=>22000,'category'=>'Drinks','image'=>'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80'],
    'smoothie' => ['name'=>'Strawberry Smoothie','description'=>'Smoothie stroberi yang creamy dan dingin.','price'=>25000,'category'=>'Drinks','image'=>'https://images.unsplash.com/photo-1546173159-315724a31696?auto=format&fit=crop&w=700&q=80'],
    'fries' => ['name'=>'Crispy French Fries','description'=>'Kentang goreng renyah dengan bumbu gurih.','price'=>20000,'category'=>'Side Dishes','image'=>'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=700&q=80'],
    'toast' => ['name'=>'Cheese Toast','description'=>'Roti panggang dengan keju leleh.','price'=>19000,'category'=>'Side Dishes','image'=>'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=700&q=80'],
];

if (!isset($_SESSION['restaurant_cart']) || !is_array($_SESSION['restaurant_cart'])) {
    $_SESSION['restaurant_cart'] = [];
}
if (!isset($_SESSION['restaurant_orders']) || !is_array($_SESSION['restaurant_orders'])) {
    $_SESSION['restaurant_orders'] = [];
}

function rupiah($amount) {
    return 'Rp ' . number_format((int)$amount, 0, ',', '.');
}
function cart_count() {
    return array_sum($_SESSION['restaurant_cart'] ?? []);
}
function cart_subtotal($products) {
    $total = 0;
    foreach (($_SESSION['restaurant_cart'] ?? []) as $id => $qty) {
        if (isset($products[$id])) $total += $products[$id]['price'] * (int)$qty;
    }
    return $total;
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
