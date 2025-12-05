<?php
session_start();

// Vérifier la soumission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$role = $_POST['role'];
$password = $_POST['password'];

// Mots de passe simples
$valid_passwords = [
    'chef' => 'chef123',
    'serveur' => 'serveur123',
    'gerant' => 'gerant123'
];

// Vérification
if (isset($valid_passwords[$role]) && $valid_passwords[$role] === $password) {
    $_SESSION['role'] = $role;
    $_SESSION['user'] = $role . '@platon.com';
    
    // Rediriger vers le dashboard approprié
    header('Location: dashboard-' . $role . '.php');
    exit();
} else {
    header('Location: login.php?error=Mot+de+passe+incorrect');
    exit();
}
?>