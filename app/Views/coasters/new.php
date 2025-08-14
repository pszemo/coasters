<?php

$this->extend('layout');
$this->section('content');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-plus"></i> Nowa kolejka górska</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/coasters">Kolejki</a></li>
                <li class="breadcrumb-item active">Nowa kolejka</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-mountain"></i> Dane kolejki górskiej</h5>
            </div>
            <div class="card-body">
                <form method="post" action="/coasters">
                    <div class="mb-3">
                        <label for="nazwa" class="form-label">Nazwa kolejki <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('nazwa') ? 'is-invalid' : '' ?>"
                            id="nazwa" name="nazwa" value="<?= old('nazwa', $input['nazwa'] ?? '') ?>" required>
                        <?php if (isset($validation) && $validation->hasError('nazwa')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('nazwa') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="liczba_personelu" class="form-label">Liczba personelu <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= isset($validation) && $validation->hasError('liczba_personelu') ? 'is-invalid' : '' ?>"
                                    id="liczba_personelu" name="liczba_personelu" value="<?= old('liczba_personelu', $input['liczba_personelu'] ?? '') ?>"
                                    min="1" required>
                                <?php if (isset($validation) && $validation->hasError('liczba_personelu')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('liczba_personelu') ?></div>
                                <?php endif; ?>
                                <div class="form-text">Dostępna liczba pracowników</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="liczba_klientow" class="form-label">Liczba klientów dziennie <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?= isset($validation) && $validation->hasError('liczba_klientow') ? 'is-invalid' : '' ?>"
                                    id="liczba_klientow" name="liczba_klientow" value="<?= old('liczba_klientow', $input['liczba_klientow'] ?? '') ?>"
                                    min="1" required>
                                <?php if (isset($validation) && $validation->hasError('liczba_klientow')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('liczba_klientow') ?></div>
                                <?php endif; ?>
                                <div class="form-text">Planowana liczba klientów do obsłużenia</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="dl_trasy" class="form-label">Długość trasy (metry) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control <?= isset($validation) && $validation->hasError('dl_trasy') ? 'is-invalid' : '' ?>"
                                    id="dl_trasy" name="dl_trasy" value="<?= old('dl_trasy', $input['dl_trasy'] ?? '') ?>"
                                    min="1" required>
                                <?php if (isset($validation) && $validation->hasError('dl_trasy')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('dl_trasy') ?></div>
                                <?php endif; ?>
                                <div class="form-text">Długość trasy w metrach (nie można zmieniać po utworzeniu)</div>
                            </div>
                        </div>
                        <!-- DODANO POLE PRĘDKOŚCI -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="predkosc" class="form-label">Prędkość kolejki (m/s) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" class="form-control <?= isset($validation) && $validation->hasError('predkosc') ? 'is-invalid' : '' ?>"
                                    id="predkosc" name="predkosc" value="<?= old('predkosc', $input['predkosc'] ?? '1.5') ?>"
                                    min="0.1" max="50" required>
                                <?php if (isset($validation) && $validation->hasError('predkosc')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('predkosc') ?></div>
                                <?php endif; ?>
                                <div class="form-text">Średnia prędkość dla wszystkich wagonów (<span id="speed-kmh">5.4</span> km/h)</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="godziny_od" class="form-label">Godzina otwarcia <span class="text-danger">*</span></label>
                                <input type="time" class="form-control <?= isset($validation) && $validation->hasError('godziny_od') ? 'is-invalid' : '' ?>"
                                    id="godziny_od" name="godziny_od" value="<?= old('godziny_od', $input['godziny_od'] ?? '08:00') ?>" required>
                                <?php if (isset($validation) && $validation->hasError('godziny_od')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('godziny_od') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="godziny_do" class="form-label">Godzina zamknięcia <span class="text-danger">*</span></label>
                                <input type="time" class="form-control <?= isset($validation) && $validation->hasError('godziny_do') ? 'is-invalid' : '' ?>"
                                    id="godziny_do" name="godziny_do" value="<?= old('godziny_do', $input['godziny_do'] ?? '18:00') ?>" required>
                                <?php if (isset($validation) && $validation->hasError('godziny_do')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('godziny_do') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Podgląd obliczeń -->
                    <div class="card bg-light mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-calculator"></i> Podgląd obliczeń</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <small class="text-muted">Czas przejazdu</small>
                                    <div class="fw-bold" id="travel-time">-</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Pełny cykl</small>
                                    <div class="fw-bold" id="full-cycle">-</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Cykle/dzień</small>
                                    <div class="fw-bold" id="cycles-per-day">-</div>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted">Czas operacyjny</small>
                                    <div class="fw-bold" id="operational-hours">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/coasters" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Anuluj
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Utwórz kolejkę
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
        const dlTrasyInput = document.getElementById('dl_trasy');
        const predkoscInput = document.getElementById('predkosc');
        const godzinaOdInput = document.getElementById('godziny_od');
        const godzinaDoInput = document.getElementById('godziny_do');

        function updateCalculations() {
            const dlTrasy = parseFloat(dlTrasyInput.value) || 0;
            const predkosc = parseFloat(predkoscInput.value) || 0;
            const godzinaOd = godzinaOdInput.value;
            const godzinaDo = godzinaDoInput.value;

            // Aktualizuj konwersję prędkości na km/h
            if (predkosc > 0) {
                document.getElementById('speed-kmh').textContent = (predkosc * 3.6).toFixed(1);
            }

            if (dlTrasy > 0 && predkosc > 0) {
                const travelTime = dlTrasy / predkosc / 60; // minuty
                const cycleTime = travelTime + 5; // + 5 minut przerwy

                document.getElementById('travel-time').textContent = travelTime.toFixed(1) + ' min';
                document.getElementById('full-cycle').textContent = cycleTime.toFixed(1) + ' min';

                // Oblicz czas operacyjny
                if (godzinaOd && godzinaDo) {
                    const start = new Date('2000-01-01 ' + godzinaOd);
                    const end = new Date('2000-01-01 ' + godzinaDo);
                    const operationalMinutes = (end - start) / (1000 * 60);
                    const operationalHours = operationalMinutes / 60;

                    document.getElementById('operational-hours').textContent = operationalHours.toFixed(1) + ' h';

                    if (operationalMinutes > 0) {
                        const cyclesPerDay = Math.floor(operationalMinutes / cycleTime);
                        document.getElementById('cycles-per-day').textContent = cyclesPerDay;
                    } else {
                        document.getElementById('cycles-per-day').textContent = '-';
                    }
                } else {
                    document.getElementById('operational-hours').textContent = '-';
                    document.getElementById('cycles-per-day').textContent = '-';
                }
            } else {
                document.getElementById('travel-time').textContent = '-';
                document.getElementById('full-cycle').textContent = '-';
                document.getElementById('cycles-per-day').textContent = '-';
            }
        }

        // Event listenery
        dlTrasyInput.addEventListener('input', updateCalculations);
        predkoscInput.addEventListener('input', updateCalculations);
        godzinaOdInput.addEventListener('change', updateCalculations);
        godzinaDoInput.addEventListener('change', updateCalculations);

        // Inicjalna kalkulacja
        updateCalculations();
    });
</script>
<?php $this->endSection(); ?>