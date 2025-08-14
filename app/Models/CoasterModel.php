<?php

namespace App\Models;

use CodeIgniter\Model;

class CoasterModel extends Model
{
    protected $table = 'coasters';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nazwa',
        'liczba_personelu',
        'liczba_klientow',
        'dl_trasy',
        'predkosc',
        'godziny_od',
        'godziny_do',
        'aktywna'  // DODAJ predkosc
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'nazwa' => 'required|min_length[3]|max_length[255]',
        'liczba_personelu' => 'required|integer|greater_than[0]',
        'liczba_klientow' => 'required|integer|greater_than[0]',
        'dl_trasy' => 'required|decimal|greater_than[0]',
        'predkosc' => 'required|decimal|greater_than[0]|less_than_equal_to[50]', // DODAJ walidację prędkości
        'godziny_od' => 'required',
        'godziny_do' => 'required',
    ];

    protected $validationMessages = [
        'predkosc' => [
            'required' => 'Prędkość kolejki jest wymagana',
            'decimal' => 'Prędkość musi być liczbą dziesiętną',
            'greater_than' => 'Prędkość musi być większa niż 0',
            'less_than_equal_to' => 'Prędkość nie może przekraczać 50 m/s (180 km/h)'
        ]
    ];

    // Reszta metod bez zmian...
    public function getCoasterWithWagons($id)
    {
        return $this->select('coasters.*, COUNT(wagons.id) as liczba_wagonow')
            ->join('wagons', 'wagons.coaster_id = coasters.id', 'left')
            ->where('coasters.id', $id)
            ->where('coasters.aktywna', 1)
            ->groupBy('coasters.id')
            ->first();
    }

    public function getAllCoastersWithStats()
    {
        return $this->select('coasters.*, COUNT(wagons.id) as liczba_wagonow')
            ->join('wagons', 'wagons.coaster_id = coasters.id AND wagons.aktywny = 1', 'left')
            ->where('coasters.aktywna', 1)
            ->groupBy('coasters.id')
            ->findAll();
    }
}
