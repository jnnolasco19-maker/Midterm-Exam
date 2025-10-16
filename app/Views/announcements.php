<?= view('templates/header', ['title' => 'Announcements']) ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-megaphone"></i> Announcements</h4>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($announcements)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No announcements available.
                    </div>
                <?php else: ?>
                    <?php foreach ($announcements as $announcement): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?= esc($announcement['title']) ?></h5>
                                <p class="card-text"><?= esc($announcement['content']) ?></p>
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> Posted on: <?= date('F j, Y g:i A', strtotime($announcement['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>