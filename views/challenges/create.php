<?php $pageTitle = 'Creer un Challenge'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <i class="bi bi-plus-circle-fill text-success"></i> Creer un Challenge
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
                <form method="POST" action="index.php?action=create_challenge" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du challenge</label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="5" required><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Categorie</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">-- Choisir --</option>
                                <option value="Design" <?php echo(isset($category) && $category === 'Design') ? 'selected' : ''; ?>>Design</option>
                                <option value="Developpement" <?php echo(isset($category) && $category === 'Developpement') ? 'selected' : ''; ?>>Developpement</option>
                                <option value="Photographie" <?php echo(isset($category) && $category === 'Photographie') ? 'selected' : ''; ?>>Photographie</option>
                                <option value="Ecriture" <?php echo(isset($category) && $category === 'Ecriture') ? 'selected' : ''; ?>>Ecriture</option>
                                <option value="Musique" <?php echo(isset($category) && $category === 'Musique') ? 'selected' : ''; ?>>Musique</option>
                                <option value="Video" <?php echo(isset($category) && $category === 'Video') ? 'selected' : ''; ?>>Video</option>
                                <option value="Art" <?php echo(isset($category) && $category === 'Art') ? 'selected' : ''; ?>>Art</option>
                                <option value="Autre" <?php echo(isset($category) && $category === 'Autre') ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Date limite</label>
                            <input type="date" class="form-control" id="deadline" name="deadline"
                                   value="<?php echo htmlspecialchars($deadline ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image (optionnel)</label>
                        <input type="file" class="form-control" id="image" name="image"
                               accept="image/jpeg,image/png,image/gif">
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-lg"></i> Creer le Challenge
                    </button>
                </form>
                <a href="index.php?action=challenges" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
