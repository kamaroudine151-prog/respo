<?php
include("connexion.php");
$classe = intval($_GET['classe']);
$students = [];
$res = $connect->query("SELECT nom, prenom FROM etudiants WHERE id_classe=$classe ORDER BY nom ASC");
while($row = $res->fetch_assoc()) $students[] = $row;
echo json_encode($students);
