<?php
$data = json_decode(file_get_contents("books.json"), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Invalid JSON: " . htmlspecialchars(json_last_error_msg()));
}

$books = $data["books"] ?? [];
$totalCopies = 0;
$availableBooks = 0;

foreach ($books as $book) {
    $totalCopies += (int)$book["copies"];
    if ($book["available"] === true) {
        $availableBooks++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 9px; text-align: left; }
        th { background: #e8eef5; }
        small { color: #666; }
    </style>
</head>
<body>
<h1>SLCB Library Catalog</h1>
<table>
    <tr>
        <th>Title</th><th>Author</th><th>Year</th>
        <th>Genres</th><th>Shelf</th><th>Status</th>
    </tr>
    <?php foreach ($books as $b): ?>
    <tr>
        <td>
            <?= htmlspecialchars($b["title"]) ?>
            <?php if ($b["subtitle"] !== null): ?>
                <br><small><?= htmlspecialchars($b["subtitle"]) ?></small>
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($b["author"]) ?></td>
        <td><?= htmlspecialchars((string)$b["year"]) ?></td>
        <td><?= htmlspecialchars(implode(", ", $b["genres"])) ?></td>
        <td><?= htmlspecialchars("Floor " . $b["shelf"]["floor"] . " · " . $b["shelf"]["section"]) ?></td>
        <td><?= $b["available"] ? "Available" : "Borrowed" ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><strong>Total copies:</strong> <?= $totalCopies ?></p>
<p><strong>Available books:</strong> <?= $availableBooks ?></p>
</body>
</html>
