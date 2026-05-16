<?php include('includes/config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product | YouthConnect Market</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="form-container">
    <h2>Add a New Product</h2>
    <form method="POST" action="">
      <label>Product Name</label>
      <input type="text" name="product_name" required>

      <label>Description</label>
      <textarea name="description" rows="3" required></textarea>

      <label>Price (N$)</label>
      <input type="number" name="price" required>

      <label>Category</label>
      <input type="text" name="category" required>

      <button type="submit" name="add_product">Add Product</button>
    </form>
  </div>
</body>
</html>

<?php
if (isset($_POST['add_product'])) {
  $name = $_POST['product_name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $category = $_POST['category'];

  $sql = "INSERT INTO products (product_name, description, price, category)
          VALUES ('$name', '$desc', '$price', '$category')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Product added successfully!');</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
