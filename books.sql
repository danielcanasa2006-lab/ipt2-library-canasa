CREATE DATABASE IF NOT EXISTS ipt2;
USE ipt2;

DROP TABLE IF EXISTS books;

CREATE TABLE books (
    isbn VARCHAR(20) PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    copies INT NOT NULL,
    available TINYINT(1) NOT NULL,
    subtitle VARCHAR(150) NULL,
    genres VARCHAR(150) NOT NULL,
    shelf_floor INT NOT NULL,
    shelf_section VARCHAR(50) NOT NULL
);

INSERT INTO books
(isbn, title, author, year, copies, available, subtitle, genres, shelf_floor, shelf_section)
VALUES
('978-971-0000-03', 'Florante at Laura', 'Francisco Balagtas', 1838, 4, 1, NULL, 'Poetry,Classic', 2, 'Filipiniana'),
('978-971-0000-04', 'Noli Me Tangere', 'Jose Rizal', 1887, 3, 1, 'Touch Me Not', 'Novel,Classic', 2, 'Filipiniana'),
('978-971-0000-05', 'El Filibusterismo', 'Jose Rizal', 1891, 2, 0, 'The Reign of Greed', 'Novel,Classic', 2, 'Filipiniana'),
('978-971-0000-06', 'The Little Prince', 'Antoine de Saint-Exupery', 1943, 5, 1, NULL, 'Fantasy,Fiction', 1, 'Fiction'),
('978-971-0000-07', 'Harry Potter and the Sorcerers Stone', 'J.K. Rowling', 1997, 4, 0, NULL, 'Fantasy,Adventure', 1, 'Fiction'),
('978-971-0000-08', 'The Hobbit', 'J.R.R. Tolkien', 1937, 3, 1, NULL, 'Fantasy,Adventure', 1, 'Fiction'),
('978-971-0000-09', 'The Diary of a Young Girl', 'Anne Frank', 1947, 2, 1, NULL, 'Biography,History', 3, 'Biography'),
('978-971-0000-10', 'Ibong Adarna', 'Anonymous', 1800, 3, 0, NULL, 'Poetry,Classic', 2, 'Filipiniana');
