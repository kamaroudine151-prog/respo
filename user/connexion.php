<?php
define("HOST","localhost");
define("USER","root");
define("PASSW","");
define("BDD","respo");
//define("HOST","sql311.infinityfree.com");
//define("USER","if0_40807492");
//define("PASSW","RGgwigsNyMFWf6");
//define("BDD","if0_40807492_respo");
$connect = mysqli_connect(HOST, USER, PASSW, BDD);
if (!$connect) {
    die("Connexion impossible à la base de données : " . mysqli_connect_error());
}