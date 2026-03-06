<?php $pageTitle = 'Tableau de bord Admin'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h1><i class="bi bi-shield-lock-fill text-danger"></i> Tableau de bord Administrateur</h1>
        <p class="text-muted">Gestion des utilisateurs de la plateforme ChallengeHub.</p>
    </div>
</div>

<ul class="nav nav-tabs mb-4">
  <li class="nav-item">
    <a class="nav-link active" href="index.php?action=admin_dashboard">Utilisateurs</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="index.php?action=admin_challenges">Challenges</a>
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
        <h5 class="mb-0"><i class="bi bi-people-fill"></i> Liste des Utilisateurs (<?php echo count($users); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Utilisateur</th>
                        <th scope="col">Email</th>
                        <th scope="col">Rôle</th>
                        <th scope="col">Date d'inscription</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Aucun utilisateur trouvé.</td>
                        </tr>
                    <?php
else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo $u['id']; ?></td>
                                <td>
                                    <strong><i class="bi bi-person"></i> <?php echo htmlspecialchars($u['username']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php
        else: ?>
                                        <span class="badge bg-secondary">User</span>
                                    <?php
        endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($u['created_at'])); ?></td>
                                <td class="text-end">
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" action="index.php?action=admin_delete_user" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cet utilisateur et toutes ses données (challenges, soumissions, etc.) ?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php
        else: ?>
                                        <span class="badge bg-light text-dark">Vous-même</span>
                                    <?php
        endif; ?>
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
