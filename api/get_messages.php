<?php
$room = $_GET['room'];
$dataFile = "../data/rooms.json";
$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$messages = $data[$room] ?? [];
header('Content-Type: application/json');
echo json_encode($messages);
