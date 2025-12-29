<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Library Management System</h1>

<!-- Add Book Form -->
<h2>Add New Book</h2>
<form action="add_book.php" method="post">
    Title: <input type="text" name="title" required><br><br>
    Author: <input type="text" name="author" required><br><br>
    Category: <input type="text" name="category" required><br><br>
    Quantity: <input type="number" name="quantity" min="1" required><br><br>
    <button type="submit">Add Book</button>
</form>

<hr>

<!-- Search by Category -->
<h2>Search Books</h2>
<form action="index.php" method="get">
    Category: <input type="text" name="category">
    <button type="submit">Search</button>
    <a href="index.php">Show All</a>
</form>

<hr>

<!-- Book List -->
<h2>All Books</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <tr style="background-color: lightblue;">
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

<?php
include 'db.php';

// Check if searching
$sql = "SELECT * FROM books";
if (isset($_GET['category']) && $_GET['category'] != "") {
    $cat = $_GET['category'];
    $sql = "SELECT * FROM books WHERE category LIKE '%$cat%'";
}

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['book_id'] . "</td>";
    echo "<td>" . $row['title'] . "</td>";
    echo "<td>" . $row['author'] . "</td>";
    echo "<td>" . $row['category'] . "</td>";
    echo "<td>" . $row['quantity'] . "</td>";
    echo "<td><a href='delete_book.php?id=" . $row['book_id'] . "' 
          onclick='return confirm(\"Delete this book?\")'>Delete</a></td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>