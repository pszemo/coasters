<?php
// app/Views/wagons/new.php - UPROSZCZONY (BEZ POLA PRĘDKOŚCI)
$this->extend('layout');
$this->section('content');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-plus"></i> Nowy wagon</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/coasters">Kolejki</a></li>
                <li class="breadcrumb-item"><a href="/coasters/<?= $coaster['id'] ?>"><?= esc($coaster['nazwa']) ?></a></li>
                <li class="breadcrumb-item active">Nowy wagon</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-train"></i> Wagon dla kolejki: <?= esc($coaster['nazwa']) ?>
                </h5>
            </div>
            <div class="card-body">
                <!-- Informacja o prędkości kolejki -->
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle"></i>
                    <strong>Prędkość kolejki:</strong> <?= $coaster['predkosc'] ?> m/s (<?= round($coaster['predkosc'] * 3.6, 1) ?> km/h)
                    <br>Wszystkie wagony w tej kolejce poruszają się z tą samą prędkością.
                </div>

                <form method="post" action="/coasters/<?= $coaster['id'] ?>/wagons">
                    <div class="mb-3">
                        <label for="nazwa" class="form-label">Nazwa wagonu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('nazwa') ? 'is-invalid' : '' ?>" 
                               id="nazwa" name="nazwa" value="<?= old('nazwa', $input['nazwa'] ?? '') ?>" required>
                        <?php if (isset($validation) && $validation->hasError('nazwa')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('nazwa') ?></div>
                        <?php endif; ?>
                        <div class="form-text">Unikalny identyfikator wagonu</div>
                    </div>

                    <div class="mb-3">
                        <label for="ilosc_miejsc" class="form-label">Liczba miejsc <span class="text-danger">*</span></label>
                        <input type="number" class="form-control <?= isset($validation) && $validation->hasError('ilosc_miejsc') ? 'is-invalid' : '' ?>" 
                               id="ilosc_miejsc" name="ilosc_miejsc" value="<?= old('ilosc_miejsc', $input['ilosc_miejsc'] ?? '') ?>" 
                               min="1" max="100" required>
                        <?php if (isset($validation) && $validation->hasError('ilosc_miejsc')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('ilosc_miejsc') ?></div>
                        <?php endif; ?>
                        <div class="form-text">Liczba pasażerów, którą może pomieścić wagon (maksymalnie 100)</div>
                    </div>

                    <!-- Podgląd obliczeń -->
                    <div class="card bg-light mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-calculator"></i> Podgląd wydajności wagonu</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <small class="text-muted">Czas przejazdu</small>
                                    <div class="fw-bold" id="travel-time"><?= round($coaster['dl_trasy'] / $coaster['predkosc'] / 60, 1) ?> min</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Pełny cykl</small>
                                    <div class="fw-bold" id="full-cycle"><?= round($coaster['dl_trasy'] / $coaster['predkosc'] / 60 + 5, 1) ?> min</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Cykle/dzień</small>
                                    <div class="fw-bold" id="cycles-per-day">
                                        <?php 
                                            $operationalMinutes = (strtotime($coaster['godziny_do']) - strtotime($coaster['godziny_od'])) / 60;
                                            $cycleTime = $coaster['dl_trasy'] / $coaster['predkosc'] / 60 + 5;
                                            echo floor($operationalMinutes / $cycleTime);
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Przepustowość/dzień</small>
                                    <div class="fw-bold" id="daily-capacity">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/coasters/<?= $coaster['id'] ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Anuluj
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Dodaj wagon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatsInput = document.getElementById('ilosc_miejsc');
    const cyclesPerDay = <?= floor($operationalMinutes / $cycleTime) ?>;
    
    function updateCapacity() {
        const seats = parseInt(seatsInput.value) || 0;
        const dailyCapacity = cyclesPerDay * seats;
        
        document.getElementById('daily-capacity').textContent = dailyCapacity.toLocaleString();
    }
    
    seatsInput.addEventListener('input', updateCapacity);
    updateCapacity(); // Inicjalna kalkulacja
});
</script>
<?php $this->endSection(); ?>