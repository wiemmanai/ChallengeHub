<?php $pageTitle = 'Admin - Challenges'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h1><i class="bi bi-shield-lock-fill text-danger"></i> Tableau de bord Administrateur</h1>
        <p class="text-muted">Gestion des challenges de la plateforme ChallengeHub.</p>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_dashboard">Utilisateurs</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="index.php?action=admin_challenges">Challenges</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_submissions">Participations</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_comments">Commentaires</a>
  </li>
</ul>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-grid-fill"></i> Liste des Challenges (<?php echo count($challenges); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col">Date limite</th>
                        <th scope="col">Créé le</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($challenges)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucun challenge trouvé.</td></tr>
                    <?php
else: ?>
                        <?php foreach ($challenges as $c): ?>
                            <tr>
                                <td><?php echo $c['id']; ?></td>
                                <td><a href="index.php?action=show_challenge&id=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></a></td>
                                <td><?php echo htmlspecialchars($c['username']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($c['category']); ?></span></td>
                                <td><?php echo date('d/m/Y', strtotime($c['deadline'])); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></td>
                                <td class="text-end">
                                    <form method="POST" action="index.php?action=admin_delete_challenge" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce challenge et toutes ses données (soumissions, commentaires, etc.) ?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <input type="hidden" name="challenge_id" value="<?php echo $c['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php
    endforeach; ?>
                    <?php
endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
