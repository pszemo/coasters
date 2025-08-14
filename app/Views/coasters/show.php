<?php

$this->extend('layout');
$this->section('content');

function getStatusClass($status) {
    switch ($status) {
        case 'OK': return 'status-ok';
        case 'PROBLEM': return 'status-error';
        case 'WARNING': return 'status-warning';
        case 'SURPLUS': return 'status-info';
        default: return '';
    }
}

function getStatusIcon($status) {
    switch ($status) {
        case 'OK': return 'fas fa-check-circle';
        case 'PROBLEM': return 'fas fa-exclamation-triangle';
        case 'WARNING': return 'fas fa-exclamation-circle';
        case 'SURPLUS': return 'fas fa-info-circle';
        default: return 'fas fa-question-circle';
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-mountain"></i> <?= esc($coaster['nazwa']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/coasters">Kolejki</a></li>
                <li class="breadcrumb-item active"><?= esc($coaster['nazwa']) ?></li>
            </ol>
        </nav>
    </div>
    <div class="btn-group">
        <a href="/coasters/<?= $coaster['id'] ?>/edit" class="btn btn-outline-primary">
            <i class="fas fa-edit"></i> Edytuj
        </a>
        <a href="/coasters/<?= $coaster['id'] ?>/wagons/new" class="btn btn-success">
            <i class="fas fa-plus"></i> Dodaj wagon
        </a>
    </div>
</div>

<!-- Status ogólny -->
<div class="card card-analysis mb-4">
    <div class="card-body">
        <h5 class="card-title">
            <i class="<?= getStatusIcon($analysis['overall_status']['status']) ?> <?= getStatusClass($analysis['overall_status']['status']) ?>"></i>
            Status ogólny: <?= $analysis['overall_status']['status'] ?>
        </h5>
        <p class="card-text <?= getStatusClass($analysis['overall_status']['status']) ?>">
            <?= esc($analysis['overall_status']['message']) ?>
        </p>
    </div>
</div>

<div class="row">
    <!-- Podstawowe informacje -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informacje podstawowe</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Godziny działania:</strong></td>
                        <td><?= $coaster['godziny_od'] ?> - <?= $coaster['godziny_do'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Długość trasy:</strong></td>
                        <td><?= number_format($coaster['dl_trasy'], 0) ?> m</td>
                    </tr>
                    <!-- DODANO PRĘDKOŚĆ KOLEJKI -->
                    <tr>
                        <td><strong>Prędkość kolejki:</strong></td>
                        <td><?= $coaster['predkosc'] ?> m/s (<?= round($coaster['predkosc'] * 3.6, 1) ?> km/h)</td>
                    </tr>
                    <tr>
                        <td><strong>Planowani klienci:</strong></td>
                        <td><?= number_format($coaster['liczba_klientow']) ?>/dzień</td>
                    </tr>
                    <tr>
                        <td><strong>Dostępny personel:</strong></td>
                        <td><?= $coaster['liczba_personelu'] ?> osób</td>
                    </tr>
                    <tr>
                        <td><strong>Czas operacyjny:</strong></td>
                        <td><?= $analysis['time_metrics']['operational_hours'] ?> godzin</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Metryki czasowe -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Metryki czasowe</h5>
            </div>
            <div class="card-body">
                <div class="metric-card">
                    <div class="row text-center">
                        <div class="col">
                            <small class="text-muted">Czas przejazdu</small>
                            <div class="h4"><?= round($analysis['time_metrics']['travel_time'], 1) ?> min</div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Pełny cykl</small>
                            <div class="h4"><?= round($analysis['time_metrics']['cycle_time'], 1) ?> min</div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Cykle/dzień</small>
                            <div class="h4"><?= $analysis['time_metrics']['cycles_per_day'] ?></div>
                        </div>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Wszystkie wagony mają identyczny czas przejazdu (<?= round($analysis['time_metrics']['travel_time'], 1) ?> min + 5 min przerwy)
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Analiza personelu -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="<?= getStatusIcon($analysis['personnel']['status']) ?> <?= getStatusClass($analysis['personnel']['status']) ?>"></i>
                    Analiza personelu
                </h5>
            </div>
            <div class="card-body">
                <div class="metric-card">
                    <div class="row text-center">
                        <div class="col">
                            <small class="text-muted">Dostępny</small>
                            <div class="h4"><?= $analysis['personnel']['available'] ?></div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Wymagany</small>
                            <div class="h4"><?= $analysis['personnel']['required_total'] ?></div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Różnica</small>
                            <div class="h4 <?= getStatusClass($analysis['personnel']['status']) ?>">
                                <?= $analysis['personnel']['difference'] >= 0 ? '+' : '' ?><?= $analysis['personnel']['difference'] ?>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="mb-0 <?= getStatusClass($analysis['personnel']['status']) ?>">
                    <?= esc($analysis['personnel']['message']) ?>
                </p>
                <small class="text-muted">
                    Kolejka: <?= $analysis['personnel']['required_coaster'] ?> + 
                    Wagony: <?= $analysis['personnel']['required_wagons'] ?>
                </small>
            </div>
        </div>
    </div>

    <!-- Analiza przepustowości -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="<?= getStatusIcon($analysis['capacity']['status']) ?> <?= getStatusClass($analysis['capacity']['status']) ?>"></i>
                    Analiza przepustowości
                </h5>
            </div>
            <div class="card-body">
                <div class="metric-card">
                    <div class="row text-center">
                        <div class="col">
                            <small class="text-muted">Wymagana</small>
                            <div class="h4"><?= number_format($analysis['capacity']['required_capacity']) ?></div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Dostępna</small>
                            <div class="h4"><?= number_format($analysis['capacity']['total_capacity']) ?></div>
                        </div>
                        <div class="col">
                            <small class="text-muted">Wykorzystanie</small>
                            <div class="h4 <?= getStatusClass($analysis['capacity']['status']) ?>">
                                <?= $analysis['capacity']['utilization_percentage'] ?>%
                            </div>
                        </div>
                    </div>
                </div>
                <p class="mb-0 <?= getStatusClass($analysis['capacity']['status']) ?>">
                    <?= esc($analysis['capacity']['message']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Wagony -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-train"></i> Wagony (<?= count($wagons) ?>)</h5>
        <a href="/coasters/<?= $coaster['id'] ?>/wagons/new" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Dodaj wagon
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($wagons)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Brak wagonów przypisanych do tej kolejki.
                <a href="/coasters/<?= $coaster['id'] ?>/wagons/new" class="alert-link">Dodaj pierwszy wagon</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nazwa</th>
                            <th>Miejsca</th>
                            <th>Przepustowość/dzień</th>
                            <th>% wykorzystania</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($analysis['time_metrics']['wagons'] as $wagonMetric): ?>
                            <?php 
                                $wagon = null;
                                foreach ($wagons as $w) {
                                    if ($w['id'] == $wagonMetric['wagon_id']) {
                                        $wagon = $w;
                                        break;
                                    }
                                }
                                
                                // Oblicz procent wykorzystania dla tego wagonu
                                $wagonUtilization = $analysis['capacity']['required_capacity'] > 0 ? 
                                    round(($wagonMetric['capacity_per_day'] / $analysis['capacity']['required_capacity']) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td>
                                    <strong><?= esc($wagon['nazwa']) ?></strong>
                                    <br><small class="text-muted">ID: <?= $wagon['id'] ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= $wagonMetric['seats'] ?></span>
                                    <br><small class="text-muted">miejsc</small>
                                </td>
                                <td>
                                    <strong><?= number_format($wagonMetric['capacity_per_day']) ?></strong>
                                    <br><small class="text-muted"><?= $wagonMetric['cycles_per_day'] ?> cykli</small>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?= min($wagonUtilization, 100) ?>%"
                                             aria-valuenow="<?= $wagonUtilization ?>" 
                                             aria-valuemin="0" aria-valuemax="100">
                                            <?= $wagonUtilization ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <form method="post" action="/coasters/<?= $coaster['id'] ?>/wagons/<?= $wagon['id'] ?>/delete" class="d-inline">
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Czy na pewno chcesz usunąć wagon \'<?= esc($wagon['nazwa']) ?>\'?')">
                                            <i class="fas fa-trash"></i> Usuń
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <th colspan="2">ŁĄCZNIE</th>
                            <th><?= number_format($analysis['time_metrics']['total_capacity']) ?></th>
                            <th>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-info" role="progressbar" 
                                         style="width: <?= min($analysis['capacity']['utilization_percentage'], 100) ?>%">
                                        <?= $analysis['capacity']['utilization_percentage'] ?>%
                                    </div>
                                </div>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <!-- Dodatkowe informacje o synchronizacji -->
            <div class="alert alert-info mt-3">
                <i class="fas fa-sync-alt"></i>
                <strong>Synchronizacja wagonów:</strong>
                Wszystkie wagony poruszają się z tą samą prędkością (<?= $coaster['predkosc'] ?> m/s) 
                i mają identyczny czas przejazdu (<?= round($analysis['time_metrics']['travel_time'], 1) ?> min).
                Zapewnia to bezpieczne odstępy i płynne działanie kolejki.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->endSection(); ?>