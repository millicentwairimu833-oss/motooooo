<?php
header('Content-Type: application/json');
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $customer_phone = $_POST['customer_phone'];
    $product_id = $_POST['product_id'];
    $special_instructions = $_POST['special_instructions'] ?? '';
    
    try {
        // Get product price
        $stmt = $pdo->prepare("SELECT price, name FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit;
        }
        
        $order_details = json_encode([
            'product_id' => $product_id,
            'product_name' => $product['name'],
            'special_instructions' => $special_instructions
        ]);
        
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, total_amount, order_details) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$customer_name, $customer_email, $customer_phone, $product['price'], $order_details]);
        
        echo json_encode(['success' => true, 'message' => 'Order placed successfully']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>