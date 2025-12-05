<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'chef') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Chef - PlatOn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stat-card { border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container mt-4">
        <h1>Dashboard Chef</h1>
        <p class="lead">Quième Platon</p>
        
        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h5>En attente</h5>
                        <h2>2</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h5>En préparation</h5>
                        <h2>1</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h5>Prêtes</h5>
                        <h2>1</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h5>Total</h5>
                        <h2>4</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Commandes en attente -->
        <div class="card mb-3">
            <div class="card-header">
                <h5>En attente (2)</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 border-start border-primary">
                    <h6>Table 5 - 18:30 (Urgent)</h6>
                    <ul>
                        <li>2x Filet de Bœuf Rossini (Cuisson saignante)</li>
                        <li>1x Bar de Ligne Rôti</li>
                    </ul>
                    <form action="process-update.php" method="POST">
                        <input type="hidden" name="order_id" value="1">
                        <input type="hidden" name="action" value="start">
                        <button type="submit" class="btn btn-primary btn-sm">Commencer la préparation</button>
                    </form>
                </div>
                
                <div class="p-3 border-start border-primary">
                    <h6>Table 3 - 18:40</h6>
                    <ul>
                        <li>2x Tartare de Saumon</li>
                        <li>1x Carpaccio de Bœuf</li>
                    </ul>
                    <form action="process-update.php" method="POST">
                        <input type="hidden" name="order_id" value="2">
                        <input type="hidden" name="action" value="start">
                        <button type="submit" class="btn btn-primary btn-sm">Commencer la préparation</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Commandes en préparation -->
        <div class="card mb-3">
            <div class="card-header">
                <h5>En préparation (1)</h5>
            </div>
            <div class="card-body">
                <div class="p-3 border-start border-warning">
                    <h6>Table 12 - 18:35</h6>
                    <ul>
                        <li>1x Foie Gras de Canard</li>
                        <li>2x Saint-Jacques Snackées</li>
                    </ul>
                    <form action="process-update.php" method="POST">
                        <input type="hidden" name="order_id" value="3">
                        <input type="hidden" name="action" value="ready">
                        <button type="submit" class="btn btn-success btn-sm">Marquer comme prêt</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Commandes prêtes -->
        <div class="card mb-3">
            <div class="card-header">
                <h5>Prêtes (1)</h5>
            </div>
            <div class="card-body">
                <div class="p-3 border-start border-success">
                    <h6>Table 8 - 18:25</h6>
                    <ul>
                        <li>1x Suprême de Volaille</li>
                        <li>1x Homard Breton</li>
                    </ul>
                    <form action="process-update.php" method="POST">
                        <input type="hidden" name="order_id" value="4">
                        <input type="hidden" name="action" value="served">
                        <button type="submit" class="btn btn-secondary btn-sm">Marquer comme servi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>