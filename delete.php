<?php
require 'connect.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $stmt = $pdo->prepare("
        DELETE FROM exam_player WHERE player_id = :id
    ");

    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT * FROM exam_player WHERE player_id = :id
");

$stmt->bindValue(':id', $id);
$stmt->execute();

$exam_player = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exam_player) {
    exit("Employee not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Delete Player</h1>

<form action="delete.php?id=<?= $exam_player['player_id'] ?>"
      method="POST">

    <p>Are you sure you want to delete
        <?= htmlspecialchars($exam_player['player_name']) ?>?
    </p>

    <button type="submit">Confirm Delete</button>

    <a class="cancel" href="index.php">Cancel</a>

</form>

</body>
</html>
