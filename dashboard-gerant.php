<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'gerant') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gérant - PlatOn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stat-card {
            border-top: 4px solid transparent;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-reservations { border-color: #007bff; }
        .stat-personnel { border-color: #28a745; }
        .stat-inventaire { border-color: #ffc107; }
        .stat-chiffre { border-color: #dc3545; }
        .time-slot {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container mt-4">
        <h1>Dashboard Gérant</h1>
        <p class="lead">Restaurant PlatOn</p>
        
        <!-- Statistiques rapides -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card stat-reservations">
                    <div class="card-body text-center">
                        <h5>Réservations</h5>
                        <h2>12</h2>
                        <small class="text-muted">Aujourd'hui</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card stat-personnel">
                    <div class="card-body text-center">
                        <h5>Personnel</h5>
                        <h2>8</h2>
                        <small class="text-muted">En service</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card stat-inventaire">
                    <div class="card-body text-center">
                        <h5>Inventaire</h5>
                        <h2>85%</h2>
                        <small class="text-muted">Niveau stock</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card stat-chiffre">
                    <div class="card-body text-center">
                        <h5>Chiffre du jour</h5>
                        <h2>2,450€</h2>
                        <small class="text-muted">Estimation</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gestion des réservations -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Gestion des réservations</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    // Créneaux horaires
                    $time_slots = [
                        '19:00' => ['statut' => 'disponible', 'client' => null],
                        '19:30' => ['statut' => 'reservee', 'client' => 'Martin', 'personnes' => 2, 'table' => 9],
                        '20:00' => ['statut' => 'reservee', 'client' => 'Bernard', 'personnes' => 4, 'table' => null],
                        '20:30' => ['statut' => 'reservee', 'client' => 'Dubois', 'personnes' => 6, 'table' => null],
                        '21:00' => ['statut' => 'reservee', 'client' => 'Lefebvre', 'personnes' => 3, 'table' => null]
                    ];
                    
                    foreach ($time_slots as $time => $details):
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="time-slot">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong><?php echo $time; ?></strong>
                                <span class="badge bg-<?php echo $details['statut'] === 'disponible' ? 'success' : 'warning'; ?>">
                                    <?php echo $details['statut'] === 'disponible' ? 'Disponible' : 'Réservée'; ?>
                                </span>
                            </div>
                            
                            <?php if ($details['client']): ?>
                                <div class="mb-2">
                                    <small><strong><?php echo $details['client']; ?></strong></small><br>
                                    <small><?php echo $details['personnes']; ?> personnes</small>
                                </div>
                            <?php else: ?>
                                <small class="text-muted">Libre</small><br>
                                <small>2 personnes max</small>
                            <?php endif; ?>
                            
                            <div class="mt-2">
                                <?php if ($details['table']): ?>
                                    <small>Table <?php echo $details['table']; ?></small>
                                    <button class="btn btn-sm btn-outline-warning float-end">Modifier</button>
                                <?php else: ?>
                                    <select class="form-select form-select-sm mb-1">
                                        <option value="">Assigner table...</option>
                                        <option value="1">Table 1 (2 places)</option>
                                        <option value="4">Table 4 (4 places)</option>
                                        <option value="8">Table 8 (8 places)</option>
                                    </select>
                                    <button class="btn btn-sm btn-success w-100">Assigner</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Réservations à assigner -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Réservations à assigner</h5>
                <button class="btn btn-sm btn-primary">Nouvelle réservation</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Heure</th>
                                <th>Personnes</th>
                                <th>Table assignée</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Bernard</td>
                                <td>20:00</td>
                                <td>4</td>
                                <td class="text-danger">Non assignée</td>
                                <td>
                                    <select class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="">Choisir...</option>
                                        <option value="4">Table 4</option>
                                        <option value="5">Table 5</option>
                                    </select>
                                    <button class="btn btn-sm btn-success ms-1">✓</button>
                                    <button class="btn btn-sm btn-danger">✗</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Dubois</td>
                                <td>20:30</td>
                                <td>6</td>
                                <td class="text-danger">Non assignée</td>
                                <td>
                                    <select class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="">Choisir...</option>
                                        <option value="8">Table 8</option>
                                        <option value="12">Table 12</option>
                                    </select>
                                    <button class="btn btn-sm btn-success ms-1">✓</button>
                                    <button class="btn btn-sm btn-danger">✗</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Lefebvre</td>
                                <td>21:00</td>
                                <td>3</td>
                                <td class="text-danger">Non assignée</td>
                                <td>
                                    <select class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="">Choisir...</option>
                                        <option value="3">Table 3</option>
                                        <option value="6">Table 6</option>
                                    </select>
                                    <button class="btn btn-sm btn-success ms-1">✓</button>
                                    <button class="btn btn-sm btn-danger">✗</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>