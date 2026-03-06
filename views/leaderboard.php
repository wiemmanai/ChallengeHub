<?php $pageTitle = 'Classement'; ?>
<?php require __DIR__ . '/layout/header.php'; ?>

<div class="text-center mb-4">
    <h1><i class="bi bi-bar-chart-fill text-warning"></i> Classement</h1>
    <p class="text-muted">Les participations les mieux notees de la plateforme</p>
</div>

<?php if (empty($topSubmissions)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-trophy display-3"></i>
        <p class="mt-3">Aucune participation notee pour le moment.</p>
    </div>
<?php
else: ?>
    <div class="table-responsive">
        <table class="table table-hover shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Participant</th>
                    <th scope="col">Challenge</th>
                    <th scope="col">Description</th>
                    <th scope="col" class="text-center">Votes</th>
                    <th scope="col">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topSubmissions as $index => $sub): ?>
                    <tr class="<?php echo $index === 0 ? 'table-warning' : ($index === 1 ? 'table-secondary' : ($index === 2 ? 'table-info' : '')); ?>">
                        <td class="text-center">
                            <?php if ($index === 0): ?>
                                <span class="badge bg-warning text-dark fs-5">
                                    <i class="bi bi-trophy-fill"></i> 1
                                </span>
                            <?php
        elseif ($index === 1): ?>
                                <span class="badge bg-secondary fs-5">
                                    <i class="bi bi-trophy"></i> 2
                                </span>
                            <?php
        elseif ($index === 2): ?>
                                <span class="badge bg-info fs-5">
                                    <i class="bi bi-trophy"></i> 3
                                </span>
                            <?php
        else: ?>
                                <span class="text-muted fw-bold"><?php echo $index + 1; ?></span>
                            <?php
        endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($sub['username']); ?></strong></td>
                        <td>
                            <a href="index.php?action=show_challenge&id=<?php echo $sub['challenge_id']; ?>">
                                <?php echo htmlspecialchars($sub['challenge_title']); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars(mb_substr($sub['description'], 0, 80)); ?>...</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-star-fill"></i> <?php echo $sub['vote_count']; ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?php echo date('d/m/Y', strtotime($sub['created_at'])); ?></td>
                    </tr>
                <?php
    endforeach; ?>
            </tbody>
        </table>
    </div>
<?php
endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>
