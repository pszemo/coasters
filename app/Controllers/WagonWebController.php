<?php


namespace App\Controllers;

use App\Models\WagonModel;
use App\Models\CoasterModel;

class WagonWebController extends BaseController
{
    protected $wagonModel;
    protected $coasterModel;

    public function __construct()
    {
        $this->wagonModel = new WagonModel();
        $this->coasterModel = new CoasterModel();
    }

    public function new($coasterId)
    {
        $coaster = $this->coasterModel->find($coasterId);

        if (!$coaster) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kolejka nie została znaleziona');
        }

        return view('wagons/new', [
            'coaster' => $coaster,
            'title' => 'Nowy wagon dla: ' . $coaster['nazwa']
        ]);
    }

    public function create($coasterId)
    {
        $coaster = $this->coasterModel->find($coasterId);

        if (!$coaster) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kolejka nie została znaleziona');
        }

        $rules = [
            'nazwa' => 'required|min_length[3]|max_length[255]',
            'ilosc_miejsc' => 'required|integer|greater_than[0]|less_than_equal_to[100]', // DODANO MAKSIMUM
        ];

        $messages = [
            'nazwa' => [
                'required' => 'Nazwa wagonu jest wymagana',
                'min_length' => 'Nazwa wagonu musi mieć co najmniej 3 znaki',
                'max_length' => 'Nazwa wagonu nie może przekraczać 255 znaków'
            ],
            'ilosc_miejsc' => [
                'required' => 'Liczba miejsc jest wymagana',
                'integer' => 'Liczba miejsc musi być liczbą całkowitą',
                'greater_than' => 'Liczba miejsc musi być większa niż 0',
                'less_than_equal_to' => 'Liczba miejsc nie może przekraczać 100'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return view('wagons/new', [
                'coaster' => $coaster,
                'title' => 'Nowy wagon dla: ' . $coaster['nazwa'],
                'validation' => $this->validator,
                'input' => $this->request->getPost()
            ]);
        }

        // Sprawdź czy nazwa wagonu jest unikalna w ramach tej kolejki
        $existingWagon = $this->wagonModel->where('coaster_id', $coasterId)
            ->where('nazwa', $this->request->getPost('nazwa'))
            ->where('aktywny', 1)
            ->first();

        if ($existingWagon) {
            return view('wagons/new', [
                'coaster' => $coaster,
                'title' => 'Nowy wagon dla: ' . $coaster['nazwa'],
                'validation' => $this->validator,
                'input' => $this->request->getPost(),
                'custom_error' => 'Wagon o tej nazwie już istnieje w tej kolejce'
            ]);
        }

        $data = [
            'coaster_id' => $coasterId,
            'nazwa' => $this->request->getPost('nazwa'),
            'ilosc_miejsc' => $this->request->getPost('ilosc_miejsc'),
            // USUNIĘTO predkosc_wagonu - teraz jest na poziomie kolejki
        ];

        $wagonId = $this->wagonModel->insert($data);

        if ($wagonId) {
            session()->setFlashdata('success', 'Wagon został utworzony pomyślnie');
        } else {
            session()->setFlashdata('error', 'Błąd podczas tworzenia wagonu');
        }

        return redirect()->to('/coasters/' . $coasterId);
    }

    public function delete($coasterId, $wagonId)
    {
        $wagon = $this->wagonModel->where('coaster_id', $coasterId)
            ->where('id', $wagonId)
            ->first();

        if (!$wagon) {
            session()->setFlashdata('error', 'Wagon nie został znaleziony');
            return redirect()->to('/coasters/' . $coasterId);
        }

        if ($this->wagonModel->update($wagonId, ['aktywny' => 0])) {
            session()->setFlashdata('success', 'Wagon został usunięty pomyślnie');
        } else {
            session()->setFlashdata('error', 'Błąd podczas usuwania wagonu');
        }

        return redirect()->to('/coasters/' . $coasterId);
    }
}
