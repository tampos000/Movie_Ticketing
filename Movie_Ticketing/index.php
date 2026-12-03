<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Ticketing</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php
require "db.php";

echo "<h1>MOVIE TICKETING</h1>";
echo "Successfully connected to Movie_Ticketing database!<br><br>";

function deleteRecord($conn, $table, $column, $id, $ticketColumn = null) {
    try {
        $conn->begin_transaction();
        if ($ticketColumn) {
            $stmt = $conn->prepare("DELETE FROM tickets WHERE $ticketColumn = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
        $stmt = $conn->prepare("DELETE FROM $table WHERE $column = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        echo "Delete failed: " . htmlspecialchars($e->getMessage()) . "<br>";
    }
}

if (isset($_POST["add_customer"])) {
    $conn->query("INSERT INTO customers (customer_id, name, age)
    VALUES ('$_POST[customer_id]', '$_POST[name]', '$_POST[age]')");
}

if (isset($_POST["add_movie"])) {
    $conn->query("INSERT INTO movies (movie_id, title, genre)
    VALUES ('$_POST[movie_id]', '$_POST[title]', '$_POST[genre]')");
}

if (isset($_POST["add_ticket"])) {
    $conn->query("INSERT INTO tickets
    (customer_id, movie_id, price, ticket_date, seat_number)
    VALUES ('$_POST[customer_id]', '$_POST[movie_id]',
    '$_POST[price]', '$_POST[ticket_date]', '$_POST[seat_number]')");
}

if (isset($_POST["update_customer"])) {
    $conn->query("UPDATE customers SET name='$_POST[name]',
    age='$_POST[age]' WHERE customer_id='$_POST[customer_id]'");
}

if (isset($_POST["update_movie"])) {
    $conn->query("UPDATE movies SET title='$_POST[title]',
    genre='$_POST[genre]' WHERE movie_id='$_POST[movie_id]'");
}

if (isset($_POST["update_ticket"])) {
    $conn->query("UPDATE tickets SET customer_id='$_POST[customer_id]',
    movie_id='$_POST[movie_id]', price='$_POST[price]',
    ticket_date='$_POST[ticket_date]', seat_number='$_POST[seat_number]'
    WHERE ticket_id='$_POST[ticket_id]'");
}

if (isset($_POST["delete_customer"])) {
    deleteRecord($conn, "customers", "customer_id", (int) $_POST["customer_id"], "customer_id");
}

if (isset($_POST["delete_movie"])) {
    deleteRecord($conn, "movies", "movie_id", (int) $_POST["movie_id"], "movie_id");
}

if (isset($_POST["delete_ticket"])) {
    deleteRecord($conn, "tickets", "ticket_id", (int) $_POST["ticket_id"]);
}

echo "<h2>Customers</h2>";
echo '<form method="post">
    <input name="customer_id" type="number" placeholder="Customer ID" required>
    <input name="name" placeholder="Name" required>
    <input name="age" type="number" placeholder="Age" required>
    <button name="add_customer">Add customer</button>
</form>';
$result = $conn->query("SELECT * FROM customers");

while ($row = $result->fetch_assoc()) {
    echo "Customer ID: ".$row["customer_id"]." | Name: ".$row["name"]." | Age: ".$row["age"];
    echo '<form method="post">
        <input type="hidden" name="customer_id" value="'.$row["customer_id"].'">
        <input name="name" value="'.htmlspecialchars($row["name"]).'" required>
        <input name="age" type="number" value="'.$row["age"].'" required>
        <button name="update_customer">Update</button>
        <button name="delete_customer">Delete</button>
    </form>';
}

echo "<h2>Movies</h2>";
echo '<form method="post">
    <input name="movie_id" type="number" placeholder="Movie ID" required>
    <input name="title" placeholder="Title" required>
    <input name="genre" placeholder="Genre" required>
    <button name="add_movie">Add movie</button>
</form>';
$result = $conn->query("SELECT * FROM movies");

while ($row = $result->fetch_assoc()) {
    echo "Movie ID: ".$row["movie_id"]." | Title: ".$row["title"]." | Genre: ".$row["genre"];
    echo '<form method="post">
        <input type="hidden" name="movie_id" value="'.$row["movie_id"].'">
        <input name="title" value="'.htmlspecialchars($row["title"]).'" required>
        <input name="genre" value="'.htmlspecialchars($row["genre"]).'" required>
        <button name="update_movie">Update</button>
        <button name="delete_movie">Delete</button>
    </form>';
}

echo "<h2>Tickets</h2>";
echo '<form method="post">
    <select name="customer_id" required>';
$customers = $conn->query("SELECT customer_id, name FROM customers");
while ($customer = $customers->fetch_assoc()) {
    echo '<option value="'.$customer["customer_id"].'">'.htmlspecialchars($customer["name"]).' (ID '.$customer["customer_id"].')</option>';
}
echo '</select>
    <select name="movie_id" required>';
$movies = $conn->query("SELECT movie_id, title FROM movies");
while ($movie = $movies->fetch_assoc()) {
    echo '<option value="'.$movie["movie_id"].'">'.htmlspecialchars($movie["title"]).' (ID '.$movie["movie_id"].')</option>';
}
echo '</select>
    <input name="price" type="number" step="0.01" placeholder="Price" required>
    <input name="ticket_date" type="date" required>
    <input name="seat_number" type="number" placeholder="Seat number" required>
    <button name="add_ticket">Add ticket</button>
</form>';
$result = $conn->query("SELECT * FROM tickets");

while ($row = $result->fetch_assoc()) {
    echo "Ticket ID: ".$row["ticket_id"]." | Customer: ".$row["customer_id"]." | Movie: ".$row["movie_id"];
    echo '<form method="post">
        <input type="hidden" name="ticket_id" value="'.$row["ticket_id"].'">
        <input name="customer_id" type="number" value="'.$row["customer_id"].'" required>
        <input name="movie_id" type="number" value="'.$row["movie_id"].'" required>
        <input name="price" type="number" step="0.01" value="'.$row["price"].'" required>
        <input name="ticket_date" type="date" value="'.$row["ticket_date"].'" required>
        <input name="seat_number" type="number" value="'.$row["seat_number"].'" required>
        <button name="update_ticket">Update</button>
        <button name="delete_ticket">Delete</button>
    </form>';
}

$conn->close();
?>

</body>
</html>
