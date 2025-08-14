<?php

namespace App\Models;

use CodeIgniter\Model;

class WagonModel extends Model
{
    protected $table = 'wagons';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'coaster_id',
        'nazwa',
        'ilosc_miejsc',
        'aktywny'  // USUŃ predkosc_wagonu
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'coaster_id' => 'required|integer',
        'nazwa' => 'required|min_length[3]|max_length[255]',
        'ilosc_miejsc' => 'required|integer|greater_than[0]|less_than_equal_to[100]', // Dodaj maksimum
    ];

    protected $validationMessages = [
        'ilosc_miejsc' => [
            'required' => 'Liczba miejsc jest wymagana',
            'integer' => 'Liczba miejsc musi być liczbą całkowitą',
            'greater_than' => 'Liczba miejsc musi być większa niż 0',
            'less_than_equal_to' => 'Liczba miejsc nie może przekraczać 100'
        ]
    ];

    public function getWagonsByCoaster($coasterId)
    {
        return $this->where('coaster_id', $coasterId)
            ->where('aktywny', 1)
            ->findAll();
    }
}
