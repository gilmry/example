<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Badges - <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Badges de <?= esc($child['name']) ?></h2>
        <a href="<?= base_url("parent/progression/{$child['id']}") ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="row g-4">
        <?php foreach ($allBadges as $badge): ?>
            <?php $earned = in_array($badge['id'], $earnedIds); ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-mk p-3 text-center <?= !$earned ? 'opacity-50' : '' ?>">
                    <div class="mb-2">
                        <img src="<?= base_url('images/badges/' . $badge['image']) ?>"
                             alt="<?= esc($badge['name']) ?>"
                             class="badge-mk <?= !$earned ? 'grayscale' : '' ?>"
                             style="<?= !$earned ? 'filter: grayscale(100%);' : '' ?>">
                    </div>
                    <h6><?= esc($badge['name']) ?></h6>
                    <small class="text-muted"><?= esc($badge['description'] ?? '') ?></small>
                    <?php if ($earned): ?>
                        <div class="mt-2">
                            <span class="badge bg-success">Obtenu !</span>
                        </div>
                    <?php else: ?>
                        <div class="mt-2">
                            <span class="badge bg-secondary">A debloquer</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Compteur -->
    <div class="text-center mt-4">
        <p class="text-muted">
            <?= count($earnedIds) ?> / <?= count($allBadges) ?> badges obtenus
        </p>
    </div>
</div>
<?= $this->endSection() ?>
