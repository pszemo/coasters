<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\CoasterModel;
use App\Models\WagonModel;
use App\Services\CoasterAnalysisService;
use CodeIgniter\HTTP\ResponseInterface;

class CoasterController extends BaseController
{
    protected $coasterModel;
    protected $wagonModel;
    protected $analysisService;

    public function __construct()
    {
        $this->coasterModel = new CoasterModel();
        $this->wagonModel = new WagonModel();
        $this->analysisService = new CoasterAnalysisService();
    }

    public function index()
    {
        try {
            $coasters = $this->coasterModel->getAllCoastersWithStats();

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $coasters,
                'message' => 'Kolejki pobrane pomyślnie'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas pobierania kolejek: ' . $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        try {
            $coaster = $this->coasterModel->find($id);

            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            $wagons = $this->wagonModel->getWagonsByCoaster($id);
            $analysis = $this->analysisService->analyzeCoaster($coaster, $wagons);

            return $this->response->setJSON([
                'status' => 'success',
                'data' => [
                    'coaster' => $coaster,
                    'wagons' => $wagons,
                    'analysis' => $analysis
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas pobierania kolejki: ' . $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        try {
            $rules = [
                'nazwa' => 'required|min_length[3]|max_length[255]',
                'liczba_personelu' => 'required|integer|greater_than[0]',
                'liczba_klientow' => 'required|integer|greater_than[0]',
                'dl_trasy' => 'required|decimal|greater_than[0]',
                'predkosc' => 'required|decimal|greater_than[0]|less_than_equal_to[50]', // DODANO PRĘDKOŚĆ
                'godziny_od' => 'required',
                'godziny_do' => 'required',
            ];

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Błędy walidacji',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            // Sprawdź dane wejściowe z JSON lub POST
            $input = $this->request->getJSON(true) ?? $this->request->getPost();

            // Dodatkowa walidacja czasu
            $godzinaOd = $input['godziny_od'];
            $godzinaDo = $input['godziny_do'];

            if (strtotime($godzinaDo) <= strtotime($godzinaOd)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Godzina zakończenia musi być późniejsza niż godzina rozpoczęcia'
                ]);
            }

            $data = [
                'nazwa' => $input['nazwa'],
                'liczba_personelu' => $input['liczba_personelu'],
                'liczba_klientow' => $input['liczba_klientow'],
                'dl_trasy' => $input['dl_trasy'],
                'predkosc' => $input['predkosc'], // DODANO PRĘDKOŚĆ
                'godziny_od' => $godzinaOd,
                'godziny_do' => $godzinaDo,
            ];

            $coasterId = $this->coasterModel->insert($data);

            if ($coasterId) {
                $coaster = $this->coasterModel->find($coasterId);
                return $this->response->setStatusCode(201)->setJSON([
                    'status' => 'success',
                    'data' => $coaster,
                    'message' => 'Kolejka utworzona pomyślnie'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas tworzenia kolejki'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas tworzenia kolejki: ' . $e->getMessage()
            ]);
        }
    }

    public function update($id)
    {
        try {
            $coaster = $this->coasterModel->find($id);

            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            $rules = [
                'nazwa' => 'permit_empty|min_length[3]|max_length[255]',
                'liczba_personelu' => 'permit_empty|integer|greater_than[0]',
                'liczba_klientow' => 'permit_empty|integer|greater_than[0]',
                'predkosc' => 'permit_empty|decimal|greater_than[0]|less_than_equal_to[50]', // DODANO PRĘDKOŚĆ
                'godziny_od' => 'permit_empty',
                'godziny_do' => 'permit_empty',
            ];

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Błędy walidacji',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            // Pobierz dane z JSON lub PUT
            $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

            $data = array_filter([
                'nazwa' => $input['nazwa'] ?? null,
                'liczba_personelu' => $input['liczba_personelu'] ?? null,
                'liczba_klientow' => $input['liczba_klientow'] ?? null,
                'predkosc' => $input['predkosc'] ?? null, // DODANO PRĘDKOŚĆ
                'godziny_od' => $input['godziny_od'] ?? null,
                'godziny_do' => $input['godziny_do'] ?? null,
            ], function ($value) {
                return $value !== null;
            });

            // Walidacja czasu jeśli oba pola są podane
            if (isset($data['godziny_od']) && isset($data['godziny_do'])) {
                if (strtotime($data['godziny_do']) <= strtotime($data['godziny_od'])) {
                    return $this->response->setStatusCode(400)->setJSON([
                        'status' => 'error',
                        'message' => 'Godzina zakończenia musi być późniejsza niż godzina rozpoczęcia'
                    ]);
                }
            }

            // Sprawdź czy prędkość została zmieniona
            $speedChanged = isset($data['predkosc']) && abs($data['predkosc'] - $coaster['predkosc']) > 0.1;

            if ($this->coasterModel->update($id, $data)) {
                $updatedCoaster = $this->coasterModel->find($id);

                $message = 'Kolejka zaktualizowana pomyślnie';
                if ($speedChanged) {
                    $message .= '. Prędkość została zmieniona - sprawdź analizę kolejki.';
                }

                return $this->response->setJSON([
                    'status' => 'success',
                    'data' => $updatedCoaster,
                    'message' => $message,
                    'speed_changed' => $speedChanged
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas aktualizacji kolejki'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas aktualizacji kolejki: ' . $e->getMessage()
            ]);
        }
    }

    public function delete($id)
    {
        try {
            $coaster = $this->coasterModel->find($id);

            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            // Soft delete
            if ($this->coasterModel->update($id, ['aktywna' => 0])) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Kolejka usunięta pomyślnie'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas usuwania kolejki'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas usuwania kolejki: ' . $e->getMessage()
            ]);
        }
    }

    public function analyze($id)
    {
        try {
            $coaster = $this->coasterModel->find($id);

            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            $wagons = $this->wagonModel->getWagonsByCoaster($id);
            $analysis = $this->analysisService->analyzeCoaster($coaster, $wagons);

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $analysis,
                'message' => 'Analiza wykonana pomyślnie'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas analizy: ' . $e->getMessage()
            ]);
        }
    }
}
