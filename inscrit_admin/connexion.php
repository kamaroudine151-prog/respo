<?php
//define("HOST","sql311.infinityfree.com");
//define("USER","if0_40807492");
//define("PASSW","RGgwigsNyMFWf6");
//define("BDD","if0_40807492_respo");
define("HOST","localhost");
define("USER","root");
define("PASSW","");
define("BDD","respo");
$connect = mysqli_connect(HOST, USER, PASSW, BDD);
if ($connect->connect_error) {
    die("Erreur de connexion : " . $connect->connect_error);
}
 