<?php
require 'connect.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $player_name = trim($_POST['player_name']);
    $city_name = trim($_POST['city_name']);
    $age = filter_var($_POST['age'], FILTER_VALIDATE_FLOAT);

    if ($player_name != "" && $city_name != "" && $age !== false && $age >= 0) {

        $stmt = $pdo->prepare("
            SELECT * FROM exam_cities
            WHERE city_name = :city_name
        ");

        $stmt->bindValue(':city_name', $city_name);
        $stmt->execute();

        $exam_cities = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($exam_cities) {
            $city_id = $exam_cities['city_id'];
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO exam_player (city_name)
                VALUES (:city_name)
            ");

            $stmt->bindValue(':city_name', $city_name);
            $stmt->execute();

            $city_id = $pdo->lastInsertId();
        }

        $stmt = $pdo->prepare("
            UPDATE exam_player 
            SET exam_player = :exam_player,
                city_name = :city_id,
                age = :age
            WHERE player_id= :id
        ");

        $stmt->bindParam(':exam_player', $player_name);
        $stmt->bindParam(':city_id', $city_name);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':id', $id);

        $stmt->execute();

        header("Location: index.php");
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT exam_player .player_id, exam_player .player_name ,
    exam_cities.city_name, exam_player  .age
    FROM exam_player 
    JOIN exam_cities
    ON exam_player .city_id = exam_cities.city_id
    WHERE exam_player .player_id ID = :id
");

$stmt->bindValue(':id', $id);
$stmt->execute();

$exam_player = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exam_player) {
    exit("exam_player  not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Player </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Player </h1>

<form action="edit.php?id=<?= $exam_player['player_id'] ?>" method="POST">

    <label>player_name</label>
    <input type="text" name="player_name"
           value="<?= htmlspecialchars($exam_player['player_name']) ?>" required>

    <label> city_name</label>
    <input type="text" name="city_name"
           value="<?= htmlspecialchars($exam_player['city_name']) ?>" required>

    <label>age</label>
    <input type="number" name="age"
           value="<?= htmlspecialchars($exam_player['age']) ?>" min="1" required>

    <button type="submit">Update player </button>

    <a class="cancel" href="index.php">Cancel</a>

</form>

</body>
</html>