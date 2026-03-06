<?php $pageTitle = 'Admin - Participations'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h1><i class="bi bi-shield-lock-fill text-danger"></i> Tableau de bord Administrateur</h1>
        <p class="text-muted">Gestion des participations de la plateforme ChallengeHub.</p>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_dashboard">Utilisateurs</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_challenges">Challenges</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="index.php?action=admin_submissions">Participations</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_comments">Commentaires</a>
  </li>
</ul>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-file-earmark-text-fill"></i> Liste des Participations (<?php echo count($submissions); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Description</th>
                        <th scope="col">Challenge</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Votes</th>
                        <th scope="col">Créé le</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($submissions)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucune participation trouvée.</td></tr>
                    <?php
else: ?>
                        <?php foreach ($submissions as $s): ?>
                            <tr>
                                <td><?php echo $s['id']; ?></td>
                                <td><span class="text-truncate d-inline-block" style="max-width: 200px;" title="<?php echo htmlspecialchars($s['description']); ?>"><?php echo htmlspecialchars($s['description']); ?></span></td>
                                <td><a href="index.php?action=show_challenge&id=<?php echo $s['challenge_id']; ?>"><?php echo htmlspecialchars($s['challenge_title'] ?? 'Challenge ' . $s['challenge_id']); ?></a></td>
                                <td><?php echo htmlspecialchars($s['username']); ?></td>
                                <td><span class="badge bg-success"><?php echo $s['vote_count']; ?> <i class="bi bi-heart-fill"></i></span></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($s['created_at'])); ?></td>
                                <td class="text-end">
                                    <form method="POST" action="index.php?action=admin_delete_submission" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette participation ?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <input type="hidden" name="submission_id" value="<?php echo $s['id']; ?>">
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
