<?php

$film = [
    "judul" => "Avengers: Endgame",
    "tahun" => 2019,
    "genre" => "Action, Sci-Fi",
    "aktor" => ["Robert Downey Jr.", "Chris Evans", "Scarlett Johansson"]
];

$jsonFilm = json_encode($film);
echo "Hasil Encode JSON: <br>";
echo $jsonFilm . "<br><br>";


$jsonString = '{
    "judul": "Inception",
    "tahun": 2010,
    "genre": "Sci-Fi, Thriller",
    "aktor": "Leonardo DiCaprio"
}';

$objectDecode = json_decode($jsonString);
echo "Akses sebagai Object: <br>";
echo "Judul: " . $objectDecode->judul . "<br>";
echo "Tahun: " . $objectDecode->tahun . "<br>";
echo "Genre: " . $objectDecode->genre . "<br>";
echo "Aktor: " . $objectDecode->aktor . "<br><br>";

$arrayDecode = json_decode($jsonString, true);
echo "Akses sebagai Array: <br>";
echo "Judul: " . $arrayDecode["judul"] . "<br>";
echo "Tahun: " . $arrayDecode["tahun"] . "<br>";
echo "Genre: " . $arrayDecode["genre"] . "<br>";
echo "Aktor: " . $arrayDecode["aktor"] . "<br>";
?>
