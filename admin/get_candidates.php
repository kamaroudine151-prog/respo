<?php
include("connexion.php");
$classe = intval($_GET['classe']);
$candidates = [];
$res = $connect->query("SELECT e.nom, e.prenom, c.poste 
                        FROM candidatures c
                        JOIN etudiants e ON c.id_etudiant = e.id_etudiant
                        WHERE e.id_classe=$classe AND c.valide=1");
while($row = $res->fetch_assoc()) $candidates[] = $row;
echo json_encode($candidates);
