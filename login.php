
<?php

header("Content-Type: application/json");

// Récupérer les données
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Vérification
if ($email === "yassinwannassi@gmail.com" && $password === "yassin123") {

    echo json_encode([
        "status" => true,
        "message" => "Connexion validée avec succès"
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => "Email ou mot de passe incorrect"
    ]);

}
