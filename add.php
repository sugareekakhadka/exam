<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $player_name = trim($_POST['player_name']);
    $city_name = trim($_POST['city_name']);
    $age = filter_var($_POST['age'], FILTER_VALIDATE_INT);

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
                INSERT INTO exam_cities (city_name)
                VALUES (:city_name)
            ");

            $stmt->bindValue(':city_name', $city_name);
            $stmt->execute();

            $city_id = $pdo->lastInsertId();
        }

        $stmt = $pdo->prepare("
            INSERT INTO exam_player (player_name, age, city_name)
            VALUES (:player_name, :age, :city_name)
        ");

        $stmt->bindValue(':player_name', $player_name);
        $stmt->bindValue(':city_id', $city_id);
        $stmt->bindValue(':age', $age);

        $stmt->execute();
    }
}

header("Location: index.php");
exit;
?>

