<?php
include("../includes/db.php");

$old_id = intval($_GET['id']);

/* GET OLD ORDER */
$order = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM orders WHERE id=$old_id
"));

/* CREATE NEW ORDER */
mysqli_query($conn,"
INSERT INTO orders (
user_id,name,email,phone,
billing_address,shipping_address,city,state,pincode,
shipping_cost,tax_amount,subtotal,total,
payment_method,payment_status,status,created_at,
replacement_for,
razorpay_payment_id,
payment_reference
)
VALUES (
'{$order['user_id']}',
'{$order['name']}',
'{$order['email']}',
'{$order['phone']}',
'{$order['billing_address']}',
'{$order['shipping_address']}',
'{$order['city']}',
'{$order['state']}',
'{$order['pincode']}',
{$order['shipping_cost']},
{$order['tax_amount']},
{$order['subtotal']},
{$order['total']},
'COD',
'pending',
'placed',
NOW(),
$old_id,
'{$order['razorpay_payment_id']}',
'{$order['payment_reference']}'
)
");

/* NEW ORDER ID */
$new_id = mysqli_insert_id($conn);

/* COPY ITEMS */
$items = mysqli_query($conn,"
SELECT * FROM order_items WHERE order_id=$old_id
");

while($it = mysqli_fetch_assoc($items)){
    mysqli_query($conn,"
    INSERT INTO order_items 
    (order_id,product_id,name,price,quantity,subtotal)
    VALUES (
    $new_id,
    {$it['product_id']},
    '{$it['name']}',
    {$it['price']},
    {$it['quantity']},
    {$it['subtotal']}
    )
    ");
}

/* UPDATE OLD ORDER WITH TIMESTAMPS */
mysqli_query($conn,"
UPDATE orders 
SET 
    replace_status='completed',
    picked_up_at = NOW(),
    replace_completed_at = NOW()
WHERE id=$old_id
");

header("Location: orders.php");
exit();
?>