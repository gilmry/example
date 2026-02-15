<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($user['first_name'] . ' ' . $user['last_name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail utilisateur</h2>
        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="row g-4">
        <!-- Infos utilisateur -->
        <div class="col-md-6">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Informations</h4>
                <table class="table table-borderless">
                    <tr><th>ID</th><td><?= $user['id'] ?></td></tr>
                    <tr><th>Nom</th><td><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></td></tr>
                    <tr><th>Email</th><td><?= esc($user['email']) ?></td></tr>
                    <tr>
                        <th>Role</th>
                        <td>
                            <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= $user['role'] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>
                            <span class="badge <?= $user['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $user['is_active'] ? 'Actif' : 'Inactif' ?>
                            </span>
                        </td>
                    </tr>
                    <tr><th>Inscription</th><td><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>

        <!-- Enfants -->
        <div class="col-md-6">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Enfants (<?= count($children) ?>)</h4>
                <?php if (empty($children)): ?>
                    <p class="text-muted">Aucun enfant enregistre.</p>
                <?php else: ?>
                    <?php foreach ($children as $child): ?>
                        <div class="d-flex align-items-center mb-3 p-2 border rounded">
                            <?php if ($child['avatar']): ?>
                                <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                                     class="avatar-circle avatar-circle-sm me-3" alt="<?= esc($child['name']) ?>">
                            <?php else: ?>
                                <div class="avatar-circle avatar-circle-sm me-3 d-flex align-items-center justify-content-center"
                                     style="background: var(--mk-blue); color: #fff; font-family: var(--mk-font-title);">
                                    <?= strtoupper(substr($child['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <strong><?= esc($child['name']) ?></strong>
                                <small class="d-block text-muted"><?= $child['age'] ?> ans | ⭐ <?= $child['total_stars'] ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
