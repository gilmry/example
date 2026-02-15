<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mes enfants<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Mes enfants</h2>
        <a href="<?= base_url('parent/children/create') ?>" class="btn btn-mk btn-mk-green">
            + Ajouter un enfant
        </a>
    </div>

    <?php if (empty($children)): ?>
        <div class="text-center py-5">
            <p class="text-muted fs-5">Aucun profil enfant pour le moment.</p>
            <a href="<?= base_url('parent/children/create') ?>" class="btn btn-mk btn-mk-blue btn-lg">
                Creer le premier profil
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($children as $child): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-mk text-center p-4">
                        <!-- Avatar -->
                        <?php if ($child['avatar']): ?>
                            <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                                 alt="<?= esc($child['name']) ?>" class="avatar-circle avatar-circle-lg mx-auto mb-3">
                        <?php else: ?>
                            <div class="avatar-circle avatar-circle-lg mx-auto mb-3 d-flex align-items-center justify-content-center"
                                 style="background: var(--mk-blue); color: #fff; font-size: 2.5rem; font-family: var(--mk-font-title);">
                                <?= strtoupper(substr($child['name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Infos -->
                        <h4><?= esc($child['name']) ?></h4>
                        <p class="text-muted"><?= esc($child['age']) ?> ans</p>

                        <!-- Etoiles -->
                        <p class="star-counter mb-3">
                            ⭐ <?= $child['total_stars'] ?> etoiles
                        </p>

                        <!-- Actions -->
                        <div class="d-flex justify-content-center gap-2">
                            <a href="<?= base_url('parent/children/profile/' . $child['id']) ?>"
                               class="btn btn-mk btn-mk-blue btn-sm">Profil</a>
                            <a href="<?= base_url('parent/children/edit/' . $child['id']) ?>"
                               class="btn btn-mk btn-mk-orange btn-sm">Modifier</a>
                            <form action="<?= base_url('parent/children/delete/' . $child['id']) ?>"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Supprimer le profil de <?= esc($child['name']) ?> ?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-mk btn-mk-red btn-sm">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
