<?php
$room = $_GET['room'];
$user = $_GET['user'] ?? null;
$membersFile = "../data/members.json";
$members = file_exists($membersFile) ? json_decode(file_get_contents($membersFile), true) : [];
if($user) $members[$room][$user] = time(); // mark active
// Remove inactive >10 sec
foreach($members[$room] ?? [] as $u=>$t){
    if(time()-$t>10) unset($members[$room][$u]);
}
file_put_contents($membersFile, json_encode($members));
header('Content-Type: application/json');
echo json_encode(array_keys($members[$room] ?? []));
