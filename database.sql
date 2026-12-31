CREATE TABLE exam_players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    playername VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    city_id INT NOT NULL,
    FOREIGN KEY (city_id) REFERENCES exam_cities(city_id)
);


INSERT INTO exam_players (player_name, city_id, age)
VALUES
('Ram', 1, 40),
('Shyam', 2, 30),
('Hari', 3, 35);


SELECT exam_player.player_id, exam_player.player_name,
       exam_cities.city_name, exam_player.age
FROM exam_player
JOIN exam_cities
ON exam_player.player_id = exam_cities.city_id;