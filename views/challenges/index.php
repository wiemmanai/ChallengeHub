<?php $pageTitle = 'Challenges'; ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="bg-primary bg-gradient text-white rounded-3 p-5 mb-4 text-center">
    <h1><i class="bi bi-trophy-fill"></i> ChallengeHub</h1>
    <p class="lead mb-0">Decouvrez et participez a des defis creatifs !</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="challenges">
            <div class="col-md-4">
                <label for="keyword" class="form-label">Rechercher</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="keyword" name="keyword"
                           placeholder="Mot-cle..." value="<?php echo htmlspecialchars($keyword ?? ''); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label">Categorie</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"
                                <?php echo(isset($category) && $category === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php
endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="sort" class="form-label">Trier par</label>
                <select class="form-select" id="sort" name="sort">
                    <option value="date" <?php echo(isset($sort) && $sort === 'date') ? 'selected' : ''; ?>>Date</option>
                    <option value="popularity" <?php echo(isset($sort) && $sort === 'popularity') ? 'selected' : ''; ?>>Popularite</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (empty($challenges)): ?>
    <div class="text-center py-5">
        <i class="bi bi-inbox text-muted display-3"></i>
        <p class="text-muted mt-3">Aucun challenge trouve.</p>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php?action=create_challenge" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Creer le premier challenge
            </a>
        <?php
    endif; ?>
    </div>
<?php
else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($challenges as $ch): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <?php if (!empty($ch['image'])): ?>
                        <img src="public/images/uploads/<?php echo htmlspecialchars($ch['image']); ?>"
                             class="card-img-top object-fit-cover" alt="<?php echo htmlspecialchars($ch['title']); ?>"
                             style="height: 200px;">
                    <?php
        else: ?>
                        <div class="card-img-top bg-primary bg-gradient d-flex align-items-center justify-content-center"
                             style="height: 200px;">
                            <i class="bi bi-lightbulb-fill text-white display-5"></i>
                        </div>
                    <?php
        endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-info"><?php echo htmlspecialchars($ch['category']); ?></span>
                            <small class="text-muted">
                                <i class="bi bi-people-fill"></i> <?php echo $ch['submission_count']; ?>
                            </small>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($ch['title']); ?></h5>
                        <p class="card-text text-muted flex-grow-1">
                            <?php echo htmlspecialchars(mb_substr($ch['description'], 0, 120)); ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="bi bi-calendar"></i> Limite: <?php echo date('d/m/Y', strtotime($ch['deadline'])); ?>
                            </small>
                            <a href="index.php?action=show_challenge&id=<?php echo $ch['id']; ?>"
                               class="btn btn-sm btn-outline-primary">
                                Voir <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-footer text-muted small">
                        <i class="bi bi-person"></i> Par <?php echo htmlspecialchars($ch['username']); ?>
                        &bull; <?php echo date('d/m/Y', strtotime($ch['created_at'])); ?>
                    </div>
                </div>
            </div>
        <?php
    endforeach; ?>
    </div>
<?php
endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
