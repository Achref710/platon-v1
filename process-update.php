<?php
session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit();
}

// Vérifier la méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard-' . $_SESSION['role'] . '.php');
    exit();
}

// Récupérer les données
$order_id = $_POST['order_id'] ?? null;
$action = $_POST['action'] ?? null;
$table_id = $_POST['table_id'] ?? null;

// Selon le rôle, traiter l'action
switch ($_SESSION['role']) {
    case 'chef':
        // Actions du chef sur les commandes
        if ($order_id && $action) {
            // Simuler la mise à jour (en réalité, on mettrait à jour la base de données)
            $status_map = [
                'start' => 'en préparation',
                'ready' => 'prête',
                'served' => 'servie'
            ];
            
            $new_status = $status_map[$action] ?? 'inconnu';
            
            echo "<!DOCTYPE html>
            <html>
            <head>
                <title>Mise à jour - PlatOn</title>
                <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
            </head>
            <body>
                <div class='container mt-5'>
                    <div class='alert alert-success'>
                        <h4>Commande mise à jour !</h4>
                        <p>Commande #$order_id marquée comme <strong>$new_status</strong>.</p>
                    </div>
                    <a href='dashboard-chef.php' class='btn btn-primary'>Retour au dashboard</a>
                </div>
            </body>
            </html>";
        }
        break;
        
    case 'serveur':
        // Actions du serveur sur les tables
        if ($table_id) {
            // Changer le statut de la table (libre → occupée → réservée → libre)
            echo "<!DOCTYPE html>
            <html>
            <head>
                <title>Table mise à jour - PlatOn</title>
                <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
            </head>
            <body>
                <div class='container mt-5'>
                    <div class='alert alert-success'>
                        <h4>Table mise à jour !</h4>
                        <p>Statut de la table #$table_id modifié.</p>
                    </div>
                    <a href='dashboard-serveur.php' class='btn btn-primary'>Retour au dashboard</a>
                </div>
            </body>
            </html>";
        }
        break;
        
    case 'gerant':
        // Actions du gérant
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Mise à jour - PlatOn</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body>
            <div class='container mt-5'>
                <div class='alert alert-success'>
                    <h4>Action effectuée !</h4>
                    <p>L'action a été enregistrée.</p>
                </div>
                <a href='dashboard-gerant.php' class='btn btn-primary'>Retour au dashboard</a>
            </div>
        </body>
        </html>";
        break;
        
    default:
        header('Location: login.php');
        exit();
}
?>