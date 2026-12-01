CREATE TABLE customers (
    customer_id INT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    age INT NOT NULL
);

INSERT INTO customers(`customer_id`, `name`, `age`) VALUES ((1, 'Anna', 18),
(2, 'Banna', 56),
(3, 'Canna', 23));

CREATE TABLE movies (
    movie_id INT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL
);

INSERT INTO movies (movie_id, title, genre) VALUES
(1, 'The Odyssey', 'Historical Epic'),
(2, 'The Devil Wears Prada 2', 'Drama'),
(3, 'Forgotten Island', 'Animation');

CREATE TABLE tickets (
    ticket_id INT PRIMARY KEY,
    customer_id INT NOT NULL,
    movie_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    ticket_date DATE NOT NULL,
    seat_number INT NOT NULL,

    FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id),

    FOREIGN KEY (movie_id)
        REFERENCES movies(movie_id)
);

INSERT INTO tickets
(ticket_id, customer_id, movie_id, price, ticket_date, seat_number)
VALUES
(1, 1, 1, 325.00, '2026-12-05', 10),
(2, 2, 2, 325.00, '2026-12-10', 15),
(3, 3, 3, 325.00, '2026-12-15', 20);