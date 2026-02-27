<?php
session_start(); // Permet de garder l'utilisateur connecté
require '../LabGenius/Connexion.php'; // Connexion à la base de données

// --- LOGIQUE INSCRIPTION ---
if (isset($_POST[''])) {
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $email = htmlspecialchars($_POST['email']);
    // On hache le mot de passe pour la sécurité
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert = $bdd->prepare("INSERT INTO utilisateurs(pseudo, email, mot_de_passe) VALUES(?, ?, ?)");
    $insert->execute([$pseudo, $email, $password]);

    $_SESSION['user'] = $pseudo; // On crée la session
    header('Location: Index.php'); // Redirection
}

// --- LOGIQUE CONNEXION ---
if (isset($_POST['connexion'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    $check = $bdd->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $check->execute([$email]);
    $data = $check->fetch();

    // On vérifie si l'utilisateur existe et si le mot de passe est bon
    if ($data && password_verify($password, $data['mot_de_passe'])) {
        $_SESSION['user'] = $data['pseudo'];
        header('Location: Index.php');
    } else {
        echo "Identifiants incorrects.";
    }
}
?>