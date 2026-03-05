<?php $pageTitle = htmlspecialchars($challenge['title']); ?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card shadow mb-4">
    <?php if (!empty($challenge['image'])): ?>
        <img src="public/images/uploads/<?php echo htmlspecialchars($challenge['image']); ?>"
             class="card-img-top object-fit-cover" alt="<?php echo htmlspecialchars($challenge['title']); ?>"
             style="max-height: 400px;">
    <?php
endif; ?>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <span class="badge bg-info fs-6"><?php echo htmlspecialchars($challenge['category']); ?></span>
                <span class="badge bg-<?php echo strtotime($challenge['deadline']) > time() ? 'success' : 'danger'; ?> fs-6">
                    <?php echo strtotime($challenge['deadline']) > time() ? 'Actif' : 'Termine'; ?>
                </span>
            </div>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $challenge['user_id']): ?>
                <div class="btn-group">
                    <a href="index.php?action=edit_challenge&id=<?php echo $challenge['id']; ?>"
                       class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form method="POST" action="index.php?action=delete_challenge" class="d-inline"
                          onsubmit="return confirm('Supprimer ce challenge ?')">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <input type="hidden" name="id" value="<?php echo $challenge['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            <?php
endif; ?>
        </div>
        <h1 class="card-title"><?php echo htmlspecialchars($challenge['title']); ?></h1>
        <p class="card-text"><?php echo nl2br(htmlspecialchars($challenge['description'])); ?></p>
        <div class="row text-muted">
            <div class="col-auto">
                <i class="bi bi-person"></i> Par <strong><?php echo htmlspecialchars($challenge['username']); ?></strong>
            </div>
            <div class="col-auto">
                <i class="bi bi-calendar"></i> Cree le <?php echo date('d/m/Y', strtotime($challenge['created_at'])); ?>
            </div>
            <div class="col-auto">
                <i class="bi bi-clock"></i> Date limite : <strong><?php echo date('d/m/Y', strtotime($challenge['deadline'])); ?></strong>
            </div>
            <div class="col-auto">
                <i class="bi bi-people-fill"></i> <?php echo count($submissions); ?> participation(s)
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['user_id']) && strtotime($challenge['deadline']) > time()): ?>
    <div class="mb-4">
        <a href="index.php?action=create_submission&challenge_id=<?php echo $challenge['id']; ?>"
           class="btn btn-success btn-lg">
            <i class="bi bi-upload"></i> Participer a ce challenge
        </a>
    </div>
<?php
endif; ?>

<h3 class="mb-3"><i class="bi bi-collection-fill"></i> Participations</h3>

<?php if (empty($submissions)): ?>
    <div class="text-center py-4 text-muted">
        <i class="bi bi-inbox display-5"></i>
        <p class="mt-2">Aucune participation pour le moment. Soyez le premier !</p>
    </div>
<?php
else: ?>
    <?php foreach ($submissions as $sub): ?>
        <div class="card shadow-sm mb-4" id="submission-<?php echo $sub['id']; ?>">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($sub['username']); ?>
                        </h5>
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($sub['created_at'])); ?>
                        </small>
                    </div>
                    <div class="text-center">
                        <form method="POST" action="index.php?action=vote" class="vote-form d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                            <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                            <input type="hidden" name="challenge_id" value="<?php echo $challenge['id']; ?>">
                            <button type="submit" class="btn btn-<?php echo $sub['has_voted'] ? 'warning' : 'outline-warning'; ?> btn-sm"
                                    <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                <i class="bi bi-star-fill"></i>
                                <span class="vote-count"><?php echo $sub['vote_count']; ?></span>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="mt-3"><?php echo nl2br(htmlspecialchars($sub['description'])); ?></p>
                <?php if (!empty($sub['image'])): ?>
                    <div class="mb-3">
                        <img src="public/images/uploads/<?php echo htmlspecialchars($sub['image']); ?>"
                             class="img-fluid rounded" alt="Image de soumission" style="max-height: 300px;">
                    </div>
                <?php
        endif; ?>
                <?php if (!empty($sub['file_link'])): ?>
                    <p>
                        <i class="bi bi-link-45deg"></i>
                        <a href="<?php echo htmlspecialchars($sub['file_link']); ?>" target="_blank" rel="noopener">
                            Voir le travail
                        </a>
                    </p>
                <?php
        endif; ?>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $sub['user_id']): ?>
                    <div class="mt-2">
                        <a href="index.php?action=edit_submission&id=<?php echo $sub['id']; ?>"
                           class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                        <form method="POST" action="index.php?action=delete_submission" class="d-inline"
                              onsubmit="return confirm('Supprimer cette participation ?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                            <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                <?php
        endif; ?>
                <hr>
                <h6><i class="bi bi-chat-dots"></i> Commentaires (<?php echo count($sub['comments']); ?>)</h6>
                <?php if (!empty($sub['comments'])): ?>
                    <div class="ms-3">
                        <?php foreach ($sub['comments'] as $comment): ?>
                            <div class="border-start border-3 border-primary ps-3 mb-2">
                                <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                <small class="text-muted">
                                    &bull; <?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?>
                                </small>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                            </div>
                        <?php
            endforeach; ?>
                    </div>
                <?php
        endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="index.php?action=add_comment" class="mt-3 comment-form">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                        <input type="hidden" name="challenge_id" value="<?php echo $challenge['id']; ?>">
                        <div class="input-group">
                            <input type="text" class="form-control" name="content"
                                   placeholder="Ajouter un commentaire..." required>
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </form>
                <?php
        endif; ?>
            </div>
        </div>
    <?php
    endforeach; ?>
<?php
endif; ?>

<a href="index.php?action=challenges" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Retour aux challenges
</a>

<?php require __DIR__ . '/../layout/footer.php'; ?>
