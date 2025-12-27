<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - Your Website</title>
<link href="https://fonts.googleapis.com/css2?family=Charm&family=Alice&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/cart.css">
</head>
<body>

<?php include("includes/navbar.html"); ?>

<main>

<div class="cart-container">
    <h2>Your Cart</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <!-- Hardcoded Product 1 -->
            <tr>
                <td>
                    <img src="images/ring.jpg" alt="Gold Ring">
                    <br>Gold Ring
                </td>
                <td>₹1,500</td>
                <td>
                    <form method="POST" style="display:inline-block;">
                        <input type="number" name="qty" class="qty-input" value="2" min="1">
                        <input type="hidden" name="id" value="1">
                        <button type="submit" name="update_qty" class="btn">Update</button>
                    </form>
                </td>
                <td>₹3,000</td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id" value="1">
                        <button type="submit" name="remove_item" class="btn">Remove</button>
                    </form>
                </td>
            </tr>
<!-- hardcoded product 2 -->



            <!-- Hardcoded Product 3 -->
            <tr>
                <td>
                    <img src="images/necklace.jpg" alt="Silver Necklace">
                    <br>Silver Necklace
                </td>
                <td>₹2,500</td>
                <td>
                    <form method="POST" style="display:inline-block;">
                        <input type="number" name="qty" class="qty-input" value="1" min="1">
                        <input type="hidden" name="id" value="2">
                        <button type="submit" name="update_qty" class="btn">Update</button>
                    </form>
                </td>
                <td>₹2,500</td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id" value="2">
                        <button type="submit" name="remove_item" class="btn">Remove</button>
                    </form>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="total">Total: ₹5,500</div>
</div>
</main>

<?php include("includes/footer.html"); ?>

</body>
</html>