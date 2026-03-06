<?php $pageTitle = 'Modifier le Challenge'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <i class="bi bi-pencil-fill text-warning"></i> Modifier le Challenge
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
                <form method="POST" action="index.php?action=edit_challenge" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="id" value="<?php echo $challenge['id']; ?>">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du challenge</label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?php echo htmlspecialchars($challenge['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="5" required><?php echo htmlspecialchars($challenge['description']); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Categorie</label>
                            <select class="form-select" id="category" name="category" required>
                                <?php
$cats = array('Design', 'Developpement', 'Photographie', 'Ecriture', 'Musique', 'Video', 'Art', 'Autre');
foreach ($cats as $cat): ?>
                                    <option value="<?php echo $cat; ?>"
                                        <?php echo $challenge['category'] === $cat ? 'selected' : ''; ?>>
                                        <?php echo $cat; ?>
                                    </option>
                                <?php
endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Date limite</label>
                            <input type="date" class="form-control" id="deadline" name="deadline"
                                   value="<?php echo htmlspecialchars($challenge['deadline']); ?>" required>
                        </div>
                    </div>
                    <?php if (!empty($challenge['image'])): ?>
                        <div class="mb-3">
                            <label class="form-label">Image actuelle</label><br>
                            <img src="public/images/uploads/<?php echo htmlspecialchars($challenge['image']); ?>"
                                 class="img-thumbnail" alt="Image du challenge" style="max-height: 150px;">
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
                <a href="index.php?action=show_challenge&id=<?php echo $challenge['id']; ?>"
                   class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
