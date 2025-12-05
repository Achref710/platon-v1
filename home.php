<?php
// pages/home.php - Page d'accueil avec formulaire de réservation
?>
<div class="container my-5">
    <h1 class="text-center mb-4">Réservez votre table chez PlatOn</h1>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h4>Informations pratiques</h4>
                    <p><strong>Adresse :</strong> 15 Rue de la Paix, 75002 Paris</p>
                    <p><strong>Téléphone :</strong> +33 1 23 45 67 89</p>
                    <p><strong>Horaires :</strong><br>
                        Mardi - Samedi : 12h-14h30 / 19h-23h<br>
                        Dimanche - Lundi : Fermé
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4>Formulaire de réservation</h4>
                    <form action="?page=process-reserve" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nom complet</label>
                            <input type="text" class="form-control" name="nom" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" name="telephone" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Personnes</label>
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