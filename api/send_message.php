<?php
$room = $_GET['room'];
$user = $_GET['user'];
$text = $_GET['text'];

$dataFile = "../data/rooms.json";
$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
if(!isset($data[$room])) $data[$room]=[];
$data[$room][] = ['user'=>$user, 'text'=>$text];
file_put_contents($dataFile, json_encode($data));
