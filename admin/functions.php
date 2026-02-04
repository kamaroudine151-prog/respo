<?php

function ajouter_log($connect, $utilisateur_id, $action, $details = null) {
    $stmt = $connect->prepare("INSERT INTO logs (utilisateur_id, action, details) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $utilisateur_id, $action, $details);
    $stmt->execute();
}
 
?>