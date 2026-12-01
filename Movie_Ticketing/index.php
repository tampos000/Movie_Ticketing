<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Ticketing</title>
</head>

<body>

    <?php
    require "db.php";

    echo "<h1>MOVIE TICKETING</h1>";

    echo "Successfully connected to Movie_Ticketing database!";
    echo "<br><br>";

    echo "<h2>Customers</h2>";

    $sql = "SELECT * FROM customers";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            echo "Customer ID: " . $row["customer_id"] . "<br>";
            echo "Name: " . $row["name"] . "<br>";
            echo "Age: " . $row["age"] . "<br><br>";

        }

    } else {
        echo "0 Results";
    }

    echo "<h2>Movies</h2>";

    $sql = "SELECT * FROM movies";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            echo "Movie ID: " . $row["movie_id"] . "<br>";
            echo "Title: " . $row["title"] . "<br>";
            echo "Genre: " . $row["genre"] . "<br><br>";

        }

    } else {
        echo "0 Results";
    }

    echo "<h2>Tickets</h2>";

    $sql = "SELECT * FROM tickets";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            echo "Ticket ID: " . $row["ticket_id"] . "<br>";
            echo "Customer ID: " . $row["customer_id"] . "<br>";
            echo "Movie ID: " . $row["movie_id"] . "<br>";
            echo "Price: " . $row["price"] . "<br>";
            echo "Ticket Date: " . $row["ticket_date"] . "<br>";
            echo "Seat Number: " . $row["seat_number"] . "<br><br>";

        }

    } else {
        echo "0 Results";
    }

    $conn->close();
    ?>

</body>

</html>
