<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\WagonModel;
use App\Models\CoasterModel;

class WagonController extends BaseController
{
    protected $wagonModel;
    protected $coasterModel;

    public function __construct()
    {
        $this->wagonModel = new WagonModel();
        $this->coasterModel = new CoasterModel();
    }

    public function create($coasterId)
    {
        try {
            // Sprawdź czy kolejka istnieje
            $coaster = $this->coasterModel->find($coasterId);
            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            $rules = [
                'nazwa' => 'required|min_length[3]|max_length[255]',
                'ilosc_miejsc' => 'required|integer|greater_than[0]|less_than_equal_to[100]',
                // USUNIĘTO predkosc_wagonu
            ];

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Błędy walidacji',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $input = $this->request->getJSON(true) ?? $this->request->getPost();

            // Sprawdź unikalność nazwy w ramach kolejki
            $existingWagon = $this->wagonModel->where('coaster_id', $coasterId)
                ->where('nazwa', $input['nazwa'])
                ->where('aktywny', 1)
                ->first();

            if ($existingWagon) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Wagon o tej nazwie już istnieje w tej kolejce'
                ]);
            }

            $data = [
                'coaster_id' => $coasterId,
                'nazwa' => $input['nazwa'],
                'ilosc_miejsc' => $input['ilosc_miejsc'],
                // USUNIĘTO predkosc_wagonu
            ];

            $wagonId = $this->wagonModel->insert($data);

            if ($wagonId) {
                $wagon = $this->wagonModel->find($wagonId);
                return $this->response->setStatusCode(201)->setJSON([
                    'status' => 'success',
                    'data' => $wagon,
                    'message' => 'Wagon utworzony pomyślnie'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas tworzenia wagonu'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas tworzenia wagonu: ' . $e->getMessage()
            ]);
        }
    }

    public function delete($coasterId, $wagonId)
    {
        try {
            $wagon = $this->wagonModel->where('coaster_id', $coasterId)
                ->where('id', $wagonId)
                ->first();

            if (!$wagon) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Wagon nie został znaleziony'
                ]);
            }

            // Soft delete
            if ($this->wagonModel->update($wagonId, ['aktywny' => 0])) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Wagon usunięty pomyślnie'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas usuwania wagonu'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas usuwania wagonu: ' . $e->getMessage()
            ]);
        }
    }

    public function index($coasterId)
    {
        try {
            // Sprawdź czy kolejka istnieje
            $coaster = $this->coasterModel->find($coasterId);
            if (!$coaster) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Kolejka nie została znaleziona'
                ]);
            }

            $wagons = $this->wagonModel->getWagonsByCoaster($coasterId);

            return $this->response->setJSON([
                'status' => 'success',
                'data' => [
                    'coaster_info' => [
                        'id' => $coaster['id'],
                        'nazwa' => $coaster['nazwa'],
                        'predkosc' => $coaster['predkosc'] // DODANO INFORMACJĘ O PRĘDKOŚCI KOLEJKI
                    ],
                    'wagons' => $wagons
                ],
                'message' => 'Wagony pobrane pomyślnie'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas pobierania wagonów: ' . $e->getMessage()
            ]);
        }
    }

    // NOWA METODA: Aktualizacja wagonu (tylko nazwa i liczba miejsc)
    public function update($coasterId, $wagonId)
    {
        try {
            $wagon = $this->wagonModel->where('coaster_id', $coasterId)
                ->where('id', $wagonId)
                ->where('aktywny', 1)
                ->first();

            if (!$wagon) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Wagon nie został znaleziony'
                ]);
            }

            $rules = [
                'nazwa' => 'permit_empty|min_length[3]|max_length[255]',
                'ilosc_miejsc' => 'permit_empty|integer|greater_than[0]|less_than_equal_to[100]',
            ];

            if (!$this->validate($rules)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Błędy walidacji',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

            $data = array_filter([
                'nazwa' => $input['nazwa'] ?? null,
                'ilosc_miejsc' => $input['ilosc_miejsc'] ?? null,
            ], function ($value) {
                return $value !== null;
            });

            // Sprawdź unikalność nazwy jeśli została zmieniona
            if (isset($data['nazwa']) && $data['nazwa'] !== $wagon['nazwa']) {
                $existingWagon = $this->wagonModel->where('coaster_id', $coasterId)
                    ->where('nazwa', $data['nazwa'])
                    ->where('aktywny', 1)
                    ->where('id !=', $wagonId)
                    ->first();

                if ($existingWagon) {
                    return $this->response->setStatusCode(400)->setJSON([
                        'status' => 'error',
                        'message' => 'Wagon o tej nazwie już istnieje w tej kolejce'
                    ]);
                }
            }

            if ($this->wagonModel->update($wagonId, $data)) {
                $updatedWagon = $this->wagonModel->find($wagonId);
                return $this->response->setJSON([
                    'status' => 'success',
                    'data' => $updatedWagon,
                    'message' => 'Wagon zaktualizowany pomyślnie'
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Błąd podczas aktualizacji wagonu'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Błąd podczas aktualizacji wagonu: ' . $e->getMessage()
            ]);
        }
    }
}
