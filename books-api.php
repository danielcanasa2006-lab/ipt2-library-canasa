<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("books.json"), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid JSON"]);
    exit;
}

$books = $data["books"] ?? [];

if (isset($_GET["genre"]) && $_GET["genre"] !== "") {
    $genre = $_GET["genre"];
    $books = array_filter($books, function ($book) use ($genre) {
        return in_array($genre, $book["genres"]);
    });
}

if (isset($_GET["available"]) && $_GET["available"] !== "") {
    $available = $_GET["available"] === "true";
    $books = array_filter($books, function ($book) use ($available) {
        return $book["available"] === $available;
    });
}

$result = [
    "count" => count($books),
    "books" => array_values($books)
];

echo json_encode($result, JSON_PRETTY_PRINT);
?>
