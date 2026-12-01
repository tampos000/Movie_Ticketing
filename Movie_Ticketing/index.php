
<?php
require_once 'db.php';

// Get all customers
$customers = $conn->query("SELECT * FROM customers");

// Get all movies
$movies = $conn->query("SELECT * FROM movies");

// Get all tickets
$tickets = $conn->query("SELECT * FROM tickets");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Ticketing System</title>
</head>
<body>

    <h1>MOVIE TICKETING SYSTEM</h1>

    <p>Successfully connected to Movie_Ticketing database!</p>

    <h2>Customers</h2>

    <?php while ($row = $customers->fetch_assoc()) { ?>
        <p>
            Customer ID: <?php echo $row['customer_id']; ?><br>
            Name: <?php echo $row['name']; ?><br>
            Age: <?php echo $row['age']; ?>
        </p>
    <?php } ?>

    <h2>Movies</h2>

    <?php while ($row = $movies->fetch_assoc()) { ?>
        <p>
            Movie ID: <?php echo $row['movie_id']; ?><br>
            Title: <?php echo $row['title']; ?><br>
            Genre: <?php echo $row['genre']; ?>
        </p>
    <?php } ?>

    <h2>Tickets</h2>

    <?php while ($row = $tickets->fetch_assoc()) { ?>
        <p>
            Ticket ID: <?php echo $row['ticket_id']; ?><br>
            Customer ID: <?php echo $row['customer_id']; ?><br>
            Movie ID: <?php echo $row['movie_id']; ?><br>
            Price: <?php echo $row['price']; ?><br>
            Ticket Date: <?php echo $row['ticket_date']; ?><br>
            Seat Number: <?php echo $row['seat_number']; ?>
        </p>
    <?php } ?>

</body>
</html>

<?php
$conn->close();
?>