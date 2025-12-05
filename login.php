<?php
session_start();
if (isset($_SESSION['role'])) {
    header('Location: dashboard-' . $_SESSION['role'] . '.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PlatOn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container" style="max-width: 400px; margin-top: 50px;">
        <div class="card">
            <div class="card-body">
                <h3 class="text-center mb-4">Connexion Staff</h3>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>
                
                <form action="process-login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="form-select" required>
                            <option value="chef">Chef de cuisine</option>
                            <option value="serveur">Serveur</option>
                            <option value="gerant">Gérant</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">Mots de passe : chef123, serveur123, gerant123</small>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>