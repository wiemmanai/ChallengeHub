<?php $pageTitle = 'Modifier ma participation'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <i class="bi bi-pencil-fill text-warning"></i> Modifier ma participation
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
                <form method="POST" action="index.php?action=edit_submission" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="id" value="<?php echo $submission['id']; ?>">
                    <div class="mb-3">
                        <label for="description" class="form-label">Description de votre travail</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="5" required><?php echo htmlspecialchars($submission['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file_link" class="form-label">Lien vers le travail (URL, optionnel)</label>
                        <input type="url" class="form-control" id="file_link" name="file_link"
                               value="<?php echo htmlspecialchars($submission['file_link'] ?? ''); ?>"
                               placeholder="https://...">
                    </div>
                    <?php if (!empty($submission['image'])): ?>
                        <div class="mb-3">
                            <label class="form-label">Image actuelle</label><br>
                            <img src="public/images/uploads/<?php echo htmlspecialchars($submission['image']); ?>"
                                 class="img-thumbnail" alt="Image actuelle" style="max-height: 150px;">
                        </div>
                    <?php
endif; ?>
                    <div class="mb-3">
                        <label for="image" class="form-label">Nouvelle image (optionnel)</label>
                        <input type="file" class="form-control" id="image" name="image"
                               accept="image/jpeg,image/png,image/gif">
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-check-lg"></i> Mettre a jour
                    </button>
                </form>
                <a href="index.php?action=show_challenge&id=<?php echo $submission['challenge_id']; ?>"
                   class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
