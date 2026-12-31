<?php
require 'connect.php';

$stmt = $pdo->prepare("
    SELECT exam_player.player_id, exam_player.player_name,
    exam_cities.city_name, exam_player.age
    FROM exam_player
    JOIN exam_cities
    ON exam_player.city_id = exam_cities.city_id
");

$stmt->execute();
$exam_players = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Players</h1>

<form action="add.php" method="POST">
    <h2>Add Player</h2>

    <label>player_name</label>
    <input type="text" name="player_name" required>

    <label>city_name</label>
    <input type="text" name="city_name" required>

    <label>age</label>
    <input type="number" name="age" min="1" required>

    <button type="submit">Add Player</button>
</form>

<h2>Players List</h2>

<table>
    <tr>
        <th>player_name</th>
        <th>age</th>
        <th>city_name</th>
        <th>actions</th>
    </tr>

    <?php foreach ($exam_players as $exam_player) { ?>
        <tr>
            <td><?= htmlspecialchars($exam_player['player_name']) ?></td>
            <td><?= htmlspecialchars($exam_player['age']) ?></td>
            <td><?= htmlspecialchars($exam_player['city_name']) ?></td>
            <td>
                <a class="edit" href="edit.php?id=<?= $exam_player['player_id'] ?>">Edit</a>
                <a class="delete" href="delete.php?id=<?= $exam_player['player_id'] ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
