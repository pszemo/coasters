
<?php
// app/Views/coasters/index.php - DODANO INFORMACJĘ O PRĘDKOŚCI
$this->extend('layout');
$this->section('content');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-mountain"></i> Kolejki górskie</h1>
    <a href="/coasters/new" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nowa kolejka
    </a>
</div>

<?php if (empty($coasters)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Brak kolejek w systemie. 
        <a href="/coasters/new" class="alert-link">Dodaj pierwszą kolejkę</a>.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($coasters as $coaster): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-mountain"></i> <?= esc($coaster['nazwa']) ?>
                        </h5>
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <small class="text-muted">Personel</small>
                                <div class="fw-bold"><?= $coaster['liczba_personelu'] ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Klienci/dzień</small>
                                <div class="fw-bold"><?= number_format($coaster['liczba_klientow']) ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Wagony</small>
                                <div class="fw-bold"><?= $coaster['liczba_wagonow'] ?></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Godziny działania:</small>
                            <div><?= $coaster['godziny_od'] ?> - <?= $coaster['godziny_do'] ?></div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Długość trasy:</small>
                            <div><?= number_format($coaster['dl_trasy'], 0) ?> m</div>
                        </div>
                        <!-- DODANO PRĘDKOŚĆ -->
                        <div class="mb-3">
                            <small class="text-muted">Prędkość:</small>
                            <div>
                                <?= $coaster['predkosc'] ?> m/s 
                                <small class="text-muted">(<?= round($coaster['predkosc'] * 3.6, 1) ?> km/h)</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="btn-group w-100" role="group">
                            <a href="/coasters/<?= $coaster['id'] ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> Szczegóły
                            </a>
                            <a href="/coasters/<?= $coaster['id'] ?>/edit" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edytuj
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $this->endSection(); ?>
