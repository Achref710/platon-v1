<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'serveur') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Serveur - PlatOn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-card {
            width: 80px; height: 80px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px; margin: 10px; cursor: pointer;
            color: white; font-weight: bold;
            transition: transform 0.2s;
        }
        .table-card:hover { transform: scale(1.05); }
        .table-libre { background: #28a745; }
        .table-occupee { background: #dc3545; }
        .table-reservee { background: #ffc107; color: #000; }
        .plan-container { display: flex; flex-wrap: wrap; }
        .reservation-item { border-left: 3px solid #6c757d; padding-left: 10px; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container mt-4">
        <h1>Dashboard Serveur</h1>
        <p class="lead">Service Platon</p>
        
        <!-- Plan des tables -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Plan des tables</h5>
                <div>
                    <span class="badge bg-success me-2">Libre</span>
                    <span class="badge bg-danger me-2">Occupée</span>
                    <span class="badge bg-warning">Réservée</span>
                </div>
            </div>
            <div class="card-body">
                <div class="plan-container justify-content-center">
                    <?php
                    // Tables de 1 à 12 avec différents statuts
                    $tables = [
                        ['num' => 1, 'places' => 2, 'statut' => 'libre'],
                        ['num' => 2, 'places' => 2, 'statut' => 'occupee', 'time' => '19:00'],
                        ['num' => 3, 'places' => 2, 'statut' => 'occupee', 'time' => '18:45', 'personnes' => 3],
                        ['num' => 4, 'places' => 4, 'statut' => 'occupee'],
                        ['num' => 5, 'places' => 4, 'statut' => 'occupee'],
                        ['num' => 6, 'places' => 2, 'statut' => 'libre'],
                        ['num' => 7, 'places' => 4, 'statut' => 'occupee', 'time' => '19:00'],
                        ['num' => 8, 'places' => 8, 'statut' => 'occupee', 'time' => '18:15', 'personnes' => 7],
                        ['num' => 9, 'places' => 2, 'statut' => 'reservee', 'time' => '19:30'],
                        ['num' => 10, 'places' => 4, 'statut' => 'reservee', 'time' => '19:30'],
                        ['num' => 11, 'places' => 2, 'statut' => 'occupee', 'time' => '18:00', 'personnes' => 2],
                        ['num' => 12, 'places' => 6, 'statut' => 'occupee']
                    ];
                    
                    foreach ($tables as $table):
                    ?>
                    <div class="table-card table-<?php echo $table['statut']; ?>"
                         onclick="changeTableStatus(<?php echo $table['num']; ?>)"
                         title="Table <?php echo $table['num']; ?> - <?php echo $table['places']; ?> places
                         <?php if (isset($table['time'])) echo ' - ' . $table['time']; ?>
                         <?php if (isset($table['personnes'])) echo ' - ' . $table['personnes'] . ' pers'; ?>">
                        <?php echo $table['num']; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">Cliquez sur une table pour changer son statut</small>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Tables libres -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Tables libres</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap">
                            <?php foreach ($tables as $table): ?>
                                <?php if ($table['statut'] === 'libre'): ?>
                                    <span class="badge bg-success fs-6 m-1 p-2">Table <?php echo $table['num']; ?></span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Réservations du jour -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Réservations du jour</h5>
                    </div>
                    <div class="card-body">
                        <div class="reservation-item mb-3">
                            <strong>Dupont</strong><br>
                            <small>2 personnes - Table 2</small>
                        </div>
                        
                        <div class="reservation-item mb-3">
                            <strong>Martin</strong><br>
                            <small>2 personnes - Table 9 (19:30)</small>
                        </div>
                        
                        <div class="reservation-item mb-3">
                            <strong>Bernard</strong><br>
                            <small>4 personnes - <span class="text-danger">À assigner</span></small>
                        </div>
                        
                        <div class="reservation-item">
                            <strong>Dubois</strong><br>
                            <small>6 personnes - <span class="text-danger">À assigner</span></small>
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-primary">+ Assigner une table</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function changeTableStatus(tableId) {
        if (confirm('Changer le statut de la table ' + tableId + ' ?')) {
            // Créer un formulaire pour envoyer la requête
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'process-update.php';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'table_id';
            input.value = tableId;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>