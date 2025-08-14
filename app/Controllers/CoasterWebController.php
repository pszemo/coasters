<?php

namespace App\Controllers;

use App\Models\CoasterModel;
use App\Models\WagonModel;
use App\Services\CoasterAnalysisService;

class CoasterWebController extends BaseController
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
        $coasters = $this->coasterModel->getAllCoastersWithStats();

        return view('coasters/index', [
            'coasters' => $coasters,
            'title' => 'Lista kolejek górskich'
        ]);
    }

    public function show($id)
    {
        $coaster = $this->coasterModel->find($id);

        if (!$coaster) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kolejka nie została znaleziona');
        }

        $wagons = $this->wagonModel->getWagonsByCoaster($id);
        $analysis = $this->analysisService->analyzeCoaster($coaster, $wagons);

        return view('coasters/show', [
            'coaster' => $coaster,
            'wagons' => $wagons,
            'analysis' => $analysis,
            'title' => 'Szczegóły kolejki: ' . $coaster['nazwa']
        ]);
    }

    public function new()
    {
        return view('coasters/new', [
            'title' => 'Nowa kolejka górska'
        ]);
    }

    public function create()
    {
        $rules = [
            'nazwa' => 'required|min_length[3]|max_length[255]',
            'liczba_personelu' => 'required|integer|greater_than[0]',
            'liczba_klientow' => 'required|integer|greater_than[0]',
            'dl_trasy' => 'required|decimal|greater_than[0]',
            'predkosc' => 'required|decimal|greater_than[0]|less_than_equal_to[50]', // DODANO PRĘDKOŚĆ
            'godziny_od' => 'required',
            'godziny_do' => 'required',
        ];

        // Dodatkowe komunikaty błędów
        $messages = [
            'predkosc' => [
                'required' => 'Prędkość kolejki jest wymagana',
                'decimal' => 'Prędkość musi być liczbą dziesiętną',
                'greater_than' => 'Prędkość musi być większa niż 0',
                'less_than_equal_to' => 'Prędkość nie może przekraczać 50 m/s (180 km/h)'
            ],
            'godziny_od' => [
                'required' => 'Godzina rozpoczęcia jest wymagana',
            ],
            'godziny_do' => [
                'required' => 'Godzina zakończenia jest wymagana',
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return view('coasters/new', [
                'title' => 'Nowa kolejka górska',
                'validation' => $this->validator,
                'input' => $this->request->getPost()
            ]);
        }

        // Dodatkowa walidacja: godzina zakończenia musi być późniejsza niż rozpoczęcia
        $godzinaOd = $this->request->getPost('godziny_od');
        $godzinaDo = $this->request->getPost('godziny_do');

        if (strtotime($godzinaDo) <= strtotime($godzinaOd)) {
            return view('coasters/new', [
                'title' => 'Nowa kolejka górska',
                'validation' => $this->validator,
                'input' => $this->request->getPost(),
                'custom_error' => 'Godzina zakończenia musi być późniejsza niż godzina rozpoczęcia'
            ]);
        }

        $data = [
            'nazwa' => $this->request->getPost('nazwa'),
            'liczba_personelu' => $this->request->getPost('liczba_personelu'),
            'liczba_klientow' => $this->request->getPost('liczba_klientow'),
            'dl_trasy' => $this->request->getPost('dl_trasy'),
            'predkosc' => $this->request->getPost('predkosc'), // DODANO PRĘDKOŚĆ
            'godziny_od' => $godzinaOd,
            'godziny_do' => $godzinaDo,
        ];

        $coasterId = $this->coasterModel->insert($data);

        if ($coasterId) {
            session()->setFlashdata('success', 'Kolejka została utworzona pomyślnie');
            return redirect()->to('/coasters/' . $coasterId);
        } else {
            session()->setFlashdata('error', 'Błąd podczas tworzenia kolejki');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $coaster = $this->coasterModel->find($id);

        if (!$coaster) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kolejka nie została znaleziona');
        }

        return view('coasters/edit', [
            'coaster' => $coaster,
            'title' => 'Edytuj kolejkę: ' . $coaster['nazwa']
        ]);
    }

    public function update($id)
    {
        $coaster = $this->coasterModel->find($id);

        if (!$coaster) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kolejka nie została znaleziona');
        }

        $rules = [
            'nazwa' => 'required|min_length[3]|max_length[255]',
            'liczba_personelu' => 'required|integer|greater_than[0]',
            'liczba_klientow' => 'required|integer|greater_than[0]',
            'predkosc' => 'required|decimal|greater_than[0]|less_than_equal_to[50]', // DODANO PRĘDKOŚĆ
            'godziny_od' => 'required',
            'godziny_do' => 'required',
        ];

        $messages = [
            'predkosc' => [
                'required' => 'Prędkość kolejki jest wymagana',
                'decimal' => 'Prędkość musi być liczbą dziesiętną',
                'greater_than' => 'Prędkość musi być większa niż 0',
                'less_than_equal_to' => 'Prędkość nie może przekraczać 50 m/s (180 km/h)'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return view('coasters/edit', [
                'coaster' => $coaster,
                'title' => 'Edytuj kolejkę: ' . $coaster['nazwa'],
                'validation' => $this->validator,
                'input' => $this->request->getPost()
            ]);
        }

        // Dodatkowa walidacja czasu
        $godzinaOd = $this->request->getPost('godziny_od');
        $godzinaDo = $this->request->getPost('godziny_do');

        if (strtotime($godzinaDo) <= strtotime($godzinaOd)) {
            return view('coasters/edit', [
                'coaster' => $coaster,
                'title' => 'Edytuj kolejkę: ' . $coaster['nazwa'],
                'validation' => $this->validator,
                'input' => $this->request->getPost(),
                'custom_error' => 'Godzina zakończenia musi być późniejsza niż godzina rozpoczęcia'
            ]);
        }

        // Sprawdź czy prędkość została zmieniona
        $newSpeed = $this->request->getPost('predkosc');
        $speedChanged = abs($newSpeed - $coaster['predkosc']) > 0.1;

        $data = [
            'nazwa' => $this->request->getPost('nazwa'),
            'liczba_personelu' => $this->request->getPost('liczba_personelu'),
            'liczba_klientow' => $this->request->getPost('liczba_klientow'),
            'predkosc' => $newSpeed, // DODANO PRĘDKOŚĆ
            'godziny_od' => $godzinaOd,
            'godziny_do' => $godzinaDo,
        ];

        if ($this->coasterModel->update($id, $data)) {
            if ($speedChanged) {
                session()->setFlashdata(
                    'success',
                    'Kolejka została zaktualizowana pomyślnie. Prędkość została zmieniona - sprawdź analizę kolejki.'
                );
            } else {
                session()->setFlashdata('success', 'Kolejka została zaktualizowana pomyślnie');
            }
            return redirect()->to('/coasters/' . $id);
        } else {
            session()->setFlashdata('error', 'Błąd podczas aktualizacji kolejki');
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        $coaster = $this->coasterModel->find($id);

        if (!$coaster) {
            session()->setFlashdata('error', 'Kolejka nie została znaleziona');
            return redirect()->to('/coasters');
        }

        if ($this->coasterModel->update($id, ['aktywna' => 0])) {
            session()->setFlashdata('success', 'Kolejka została usunięta pomyślnie');
        } else {
            session()->setFlashdata('error', 'Błąd podczas usuwania kolejki');
        }

        return redirect()->to('/coasters');
    }
}
