<?php

$this->extend('layout');
$this->section('content');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-edit"></i> Edytuj kolejkę: <?= esc($coaster['nazwa']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/coasters">Kolejki</a></li>
                <li class="breadcrumb-item"><a href="/coasters/<?= $coaster['id'] ?>"><?= esc($coaster['nazwa']) ?></a></li>
                <li class="breadcrumb-item active">Edycja</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-mountain"></i> Edycja danych kolejki</h5>
            </div>
            <div class="card-body">
                <form method="post" action="/coasters/<?= $coaster['id'] ?>/update">
                    <div class="mb-3">
                        <label for="nazwa" class="form-label">Nazwa kolejki <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('nazwa') ? 'is-invalid' : '' ?>" 
                               id="nazwa" name="nazwa" value="<?= old('nazwa', $input['nazwa'] ?? $coaster['nazwa']) ?>" required>
                        <?php if (isset($validation) && $validation->hasError('nazwa')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('nazwa') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="liczba_personelu" class="form-label">Liczba personelu <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= isset($validation) && $validation->hasError('liczba_personelu') ? 'is-invalid' : '' ?>" 
                                       id="liczba_personelu" name="liczba_personelu" 
                                       value="<?= old('liczba_personelu', $input['liczba_personelu'] ?? $coaster['liczba_personelu']) ?>" 
                                       min="1" required>
                                <?php if (isset($validation) && $validation->hasError('liczba_personelu')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('liczba_personelu') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="liczba_klientow" class="form-label">Liczba klientów dziennie <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= isset($validation) && $validation->hasError('liczba_klientow') ? 'is-invalid' : '' ?>" 
                                       id="liczba_klientow" name="liczba_klientow" 
                                       value="<?= old('liczba_klientow', $input['liczba_klientow'] ?? $coaster['liczba_klientow']) ?>" 
                                       min="1" required>
                                <?php if (isset($validation) && $validation->hasError('liczba_klientow')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('liczba_klientow') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="dl_trasy" class="form-label">Długość trasy (metry)</label>
                                <input type="number" step="0.01" class="form-control" id="dl_trasy" 
                                       value="<?= $coaster['dl_trasy'] ?>" readonly>
                                <div class="form-text">Długość trasy nie może być zmieniana po utworzeniu kolejki</div>
                            </div>
                        </div>
                        <!-- DODANO POLE PRĘDKOŚCI (EDYTOWALNE) -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="predkosc" class="form-label">Prędkość kolejki (m/s) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" class="form-control <?= isset($validation) && $validation->hasError('predkosc') ? 'is-invalid' : '' ?>" 
                                       id="predkosc" name="predkosc" 
                                       value="<?= old('predkosc', $input['predkosc'] ?? $coaster['predkosc']) ?>" 
                                       min="0.1" max="50" required>
                                <?php if (isset($validation) && $validation->hasError('predkosc')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('predkosc') ?></div>
                                <?php endif; ?>
                                <div class="form-text">
                                    Zmiana prędkości wpłynie na wszystkie wagony (<span id="speed-kmh">-</span> km/h)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="godziny_od" class="form-label">Godzina otwarcia <span class="text-danger">*</span></label>
                                <input type="time" class="form-control <?= isset($validation) && $validation->hasError('godziny_od') ? 'is-invalid' : '' ?>" 
                                       id="godziny_od" name="godziny_od" 
                                       value="<?= old('godziny_od', $input['godziny_od'] ?? $coaster['godziny_od']) ?>" required>
                                <?php if (isset($validation) && $validation->hasError('godziny_od')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('godziny_od') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="godziny_do" class="form-label">Godzina zamknięcia <span class="text-danger">*</span></label>
                                <input type="time" class="form-control <?= isset($validation) && $validation->hasError('godziny_do') ? 'is-invalid' : '' ?>" 
                                       id="godziny_do" name="godziny_do" 
                                       value="<?= old('godziny_do', $input['godziny_do'] ?? $coaster['godziny_do']) ?>" required>
                                <?php if (isset($validation) && $validation->hasError('godziny_do')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('godziny_do') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Alert o wpływie zmiany prędkości -->
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Uwaga:</strong> Zmiana prędkości kolejki wpłynie na obliczenia dla wszystkich istniejących wagonów.
                        Po zapisaniu zmian, sprawdź analizę kolejki aby upewnić się, że parametry są nadal optymalne.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/coasters/<?= $coaster['id'] ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Anuluj
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Zapisz zmiany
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
    const predkoscInput = document.getElementById('predkosc');
    
    function updateSpeedDisplay() {
        const predkosc = parseFloat(predkoscInput.value) || 0;
        if (predkosc > 0) {
            document.getElementById('speed-kmh').textContent = (predkosc * 3.6).toFixed(1);
        } else {
            document.getElementById('speed-kmh').textContent = '-';
        }
    }
    
    predkoscInput.addEventListener('input', updateSpeedDisplay);
    updateSpeedDisplay(); // Inicjalna aktualizacja
});
</script>
<?php $this->endSection(); ?>
