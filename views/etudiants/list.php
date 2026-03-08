<?php require_once __DIR__ . '/../header.php'; ?>

<div class="container mt-4">
    <!-- Header with Icon -->
    <div class="page-header d-flex align-items-center mb-4">
        <h1 class="d-flex align-items-center">
            <i class="fas fa-clipboard-list me-2 text-warning" style="font-size: 1.5em; margin-right: 10px; color: #e67e22;"></i>
            Liste des étudiants
        </h1>
    </div>

    <!-- Search Bar -->
    <div class="search-container d-flex justify-content-end mb-4">
        <form action="/etudiants/rechercher" method="GET" class="search-form d-flex">
            <input type="text" name="q" class="form-control" placeholder="Rechercher un étudiant..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button class="btn btn-search" type="submit">
                <i class="fas fa-search"></i> Rechercher
            </button>
        </form>
    </div>

    <?php if (empty($etudiants)): ?>
        <div class="alert alert-info">Aucun étudiant trouvé.</div>
    <?php else: ?>
        <div class="card-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Classe</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Date de<br>création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($etudiant['nom'] ?? '') ?></strong></td>
                            <td><?= htmlspecialchars($etudiant['email'] ?? '') ?></td>
                            <td>
                                <span class="d-block"><?= htmlspecialchars($etudiant['classe'] ?? '') ?></span>
                            </td>
                            <td><?= htmlspecialchars($etudiant['telephone'] ?? '') ?></td>
                            <td><?= htmlspecialchars($etudiant['adresse'] ?? '') ?></td>
                            <td>
                                <?php if (isset($etudiant['date_creation'])): ?>
                                <?php 
                                    $date = $etudiant['date_creation']->toDateTime();
                                    //afficher timezone euro
                                    $date->setTimezone(new \DateTimeZone('Europe/Paris')); 
                                ?>
                                <strong><?= $date->format('d/m/Y') ?></strong><br>
                                <small class="text-muted"><?= $date->format('H:i') ?></small>
                            <?php endif; ?>
                            </td>
                            <td>
                                <a href="/etudiants/editer?id=<?= $etudiant['_id'] ?>" class="btn btn-action btn-edit">
                                    <i class="fas fa-pencil-alt"></i> Modifier
                                </a>
                                <a href="/etudiants/supprimer?id=<?= $etudiant['_id'] ?>" 
                                   class="btn btn-action btn-delete"
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
