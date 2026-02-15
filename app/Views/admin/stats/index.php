<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Statistiques<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Statistiques globales</h2>
        <a href="<?= base_url('admin/stats/export-csv') ?>" class="btn btn-mk btn-mk-green">Exporter CSV</a>
    </div>

    <!-- Stats par niveau -->
    <div class="card card-mk p-4 mb-4">
        <h4 class="mb-3">Performance par niveau</h4>
        <?php if (empty($levelStats)): ?>
            <p class="text-muted">Aucune donnee disponible.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Niveau</th>
                            <th>Sessions</th>
                            <th>Taux de reussite</th>
                            <th>Duree moyenne</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($levelStats as $ls): ?>
                            <tr>
                                <td><strong><?= esc($ls['level_name']) ?></strong></td>
                                <td><?= $ls['total_sessions'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress progress-mk flex-grow-1" style="height: 15px;">
                                            <div class="progress-bar" style="width: <?= $ls['success_rate'] ?>%;"></div>
                                        </div>
                                        <span class="badge <?= $ls['success_rate'] >= 70 ? 'bg-success' : ($ls['success_rate'] >= 50 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                            <?= $ls['success_rate'] ?>%
                                        </span>
                                    </div>
                                </td>
                                <td><?= gmdate('i:s', $ls['avg_duration']) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/stats/level/' . $ls['level_id']) ?>"
                                       class="btn btn-sm btn-mk btn-mk-blue">Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Top enfants -->
    <div class="card card-mk p-4">
        <h4 class="mb-3">Top 10 enfants (etoiles)</h4>
        <?php if (empty($topChildren)): ?>
            <p class="text-muted">Aucune donnee.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>#</th><th>Enfant</th><th>Parent</th><th>Etoiles</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topChildren as $i => $c): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($c['name']) ?></strong></td>
                                <td><?= esc($c['parent_name']) ?></td>
                                <td>⭐ <?= $c['total_stars'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
