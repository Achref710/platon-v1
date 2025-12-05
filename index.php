<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlatOn - Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container my-5">
        <h1 class="text-center">Réservez votre table chez PlatOn</h1>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h4>Informations</h4>
                        <p><strong>Adresse :</strong> 15 Rue de la Paix, Paris</p>
                        <p><strong>Téléphone :</strong> +33 1 23 45 67 89</p>
                        <p><strong>Horaires :</strong> Mardi-Samedi 12h-14h30 / 19h-23h</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4>Formulaire de réservation</h4>
                        <form action="process-reserve.php" method="POST">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nom" placeholder="Votre nom" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" class="form-control" name="telephone" placeholder="Téléphone" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <input type="date" class="form-control" name="date" required>
                                </div>
                                <div class="col">
                                    <select class="form-select" name="personnes" required>
                                        <option value="2">2 personnes</option>
                                        <option value="4">4 personnes</option>
                                        <option value="6">6 personnes</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Réserver</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>