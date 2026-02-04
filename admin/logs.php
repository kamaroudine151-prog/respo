<?php
include("connexion.php");

$logs = $connect->query("SELECT l.*, a.nom, a.prenom 
    FROM logs l
    JOIN admins a ON l.utilisateur_id = a.id_admin
    ORDER BY l.date_action DESC
");

while($log = $logs->fetch_assoc()) {
    echo $log['date_action']." - ".$log['nom']." ".$log['prenom']." - ".$log['action']." - ".$log['details']."<br>";
}
?>
