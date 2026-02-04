<?php
//session_start();
include_once("connexion.php");

/* ==========================
   1. Vérifie que l’étudiant est connecté
   ========================== */
if (!isset($_SESSION['id_etudiant'])) {
    // Étudiant non connecté → retourne à la page de login
    header("Location: index.php");
    exit;
}

$id_etudiant = $_SESSION['id_etudiant'];

/* ==========================
   2. Récupère la classe de l’étudiant
   ========================== */
$stmt = $connect->prepare("SELECT classe_id, nom, prenom FROM etudiants WHERE id_etudiant = ? LIMIT 1");
$stmt->bind_param("i", $id_etudiant);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$id_classe = $row['classe_id'] ?? null;
$_SESSION['id_classe'] = $id_classe; // sécurité
$_SESSION['prenom'] = $row['prenom'] ?? '';
$_SESSION['nom'] = $row['nom'] ?? '';

/* ==========================
   3. Récupère le nom de la classe
   ========================== */
$nom_classe = null;
if ($id_classe) {
    $stmt2 = $connect->prepare("SELECT nom_classe FROM classes WHERE id_classe = ? LIMIT 1");
    $stmt2->bind_param("i", $id_classe);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    if ($cl = $res2->fetch_assoc()) {
        $nom_classe = $cl['nom_classe'];
    }
}
$_SESSION['nom_classe'] = $nom_classe ?? 'Non définie';

/* ==========================
   4. Vérifie l’état du vote pour la classe
   ========================== */

   date_default_timezone_set('Africa/Porto-Novo');
   $now = new DateTime();
   
   $stmt3 = $connect->prepare("SELECT debut_vote, fin_vote, statut
       FROM parametres_vote
       WHERE id_classe = ?
       LIMIT 1
   ");
   $stmt3->bind_param("i", $id_classe);
   $stmt3->execute();
   $res3 = $stmt3->get_result();
   $param = $res3->fetch_assoc();
   
   // États du vote
   $vote_en_cours = false;
   $vote_pas_encore = false;
   $vote_termine = false;
   $vote_non_programme = false;
   $vote_nul = false;
   
   if (!$param) {
   
       $vote_non_programme = true;
   
   } else {
   
       $debut = new DateTime($param['debut_vote']);
       $fin   = new DateTime($param['fin_vote']);
       $statut = $param['statut'];
   
       if ($now < $debut) {
           $vote_pas_encore = true;
       } elseif ($now >= $debut && $now <= $fin && $statut === 'en_cours') {
           $vote_en_cours = true;
       } else {
           $vote_termine = true;
   
           if ($statut === 'nul') {
               $vote_nul = true;
           }
       }
   }
   

/* ==========================
   5. Stocke les états dans la session pour toutes les pages
   ========================== */
   $_SESSION['vote_en_cours'] = $vote_en_cours;
   $_SESSION['vote_pas_encore'] = $vote_pas_encore;
   $_SESSION['vote_termine'] = $vote_termine;
   $_SESSION['vote_non_programme'] = $vote_non_programme;
   $_SESSION['vote_nul'] = $vote_nul;
   
