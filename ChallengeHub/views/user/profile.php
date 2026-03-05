<?php $pageTitle = 'Mon Profil'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <i class="bi bi-person-circle text-primary"></i> Mon Profil
                </h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php
    endforeach; ?>
                        </ul>
                    </div>
                <?php
endif; ?>
                <div class="text-center mb-4">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img src="public/images/uploads/<?php echo htmlspecialchars($user['profile_image']); ?>"
                             alt="Photo de profil" class="rounded-circle object-fit-cover" width="120" height="120">
                    <?php
else: ?>
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill text-white display-5"></i>
                        </div>
                    <?php
endif; ?>
                </div>
                <form method="POST" action="index.php?action=update_profile" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nom d'utilisateur</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?php echo htmlspecialchars($user['username']); ?>" required minlength="3">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Photo de profil</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image"
                               accept="image/jpeg,image/png,image/gif">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Mettre a jour
                    </button>
                </form>
                <hr>
                <form method="POST" action="index.php?action=change_password">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <h5 class="mb-3"><i class="bi bi-key"></i> Changer le mot de passe</h5>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Mot de passe actuel</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_new_password" class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-check-circle"></i> Modifier le mot de passe
                    </button>
                </form>
                <hr>
                <p class="text-muted small">
                    <i class="bi bi-calendar"></i> Membre depuis le <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                </p>
                <form method="POST" action="index.php?action=delete_account"
                      onsubmit="return confirm('Etes-vous sur de vouloir supprimer votre compte ?')">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash"></i> Supprimer mon compte
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
