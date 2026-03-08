<?php require_once __DIR__ . '/../header.php'; ?>

<div class="container mt-4">
    <h1>Modifier un étudiant</h1>
    
    <form action="/etudiants/modifier" method="POST" class="mt-4">
        <input type="hidden" name="id" value="<?= $etudiant['_id'] ?>">
        
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($etudiant['nom'] ?? '') ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($etudiant['email'] ?? '') ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="classe" class="form-label">Classe</label>
            <input type="text" class="form-control" id="classe" name="classe" value="<?= htmlspecialchars($etudiant['classe'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" value="<?= htmlspecialchars($etudiant['telephone'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <textarea class="form-control" id="adresse" name="adresse" rows="3"><?= htmlspecialchars($etudiant['adresse'] ?? '') ?></textarea>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="/" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
