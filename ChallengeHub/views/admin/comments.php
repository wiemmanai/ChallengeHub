<?php $pageTitle = 'Admin - Commentaires'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h1><i class="bi bi-shield-lock-fill text-danger"></i> Tableau de bord Administrateur</h1>
        <p class="text-muted">Gestion des commentaires de la plateforme ChallengeHub.</p>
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
    <a class="nav-link" href="index.php?action=admin_submissions">Participations</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="index.php?action=admin_comments">Commentaires</a>
  </li>
</ul>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-chat-text-fill"></i> Liste des Commentaires (<?php echo count($comments); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Message</th>
                        <th scope="col">Challenge</th>
                        <th scope="col">Créé le</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($comments)): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun commentaire trouvé.</td></tr>
                    <?php
else: ?>
                        <?php foreach ($comments as $c): ?>
                            <tr>
                                <td><?php echo $c['id']; ?></td>
                                <td><?php echo htmlspecialchars($c['username']); ?></td>
                                <td><span class="text-truncate d-inline-block" style="max-width: 300px;" title="<?php echo htmlspecialchars($c['content']); ?>"><?php echo nl2br(htmlspecialchars($c['content'])); ?></span></td>
                                <td><?php echo htmlspecialchars($c['challenge_title'] ?? 'Challenge'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></td>
                                <td class="text-end">
                                    <form method="POST" action="index.php?action=admin_delete_comment" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <input type="hidden" name="comment_id" value="<?php echo $c['id']; ?>">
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
