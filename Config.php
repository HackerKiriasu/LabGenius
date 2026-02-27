<?php
$host = 'localhost';
$dbname = 'labgénius';
$user = 'root';
$pass = '';

try {
    // Connexion via PDO pour plus de sécurité
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>
