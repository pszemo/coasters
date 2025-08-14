<?php

namespace App\Services;

class CoasterAnalysisService
{
    public function analyzeCoaster(array $coaster, array $wagons): array
    {
        // Podstawowe obliczenia
        $timeAnalysis = $this->calculateTimeMetrics($coaster, $wagons);
        $personnelAnalysis = $this->analyzePersonnel($coaster, $wagons);
        $capacityAnalysis = $this->analyzeCapacity($coaster, $wagons, $timeAnalysis);
        $scheduleAnalysis = $this->analyzeSchedule($coaster, $wagons, $timeAnalysis);

        // Określenie ogólnego statusu
        $overallStatus = $this->determineOverallStatus([
            $personnelAnalysis,
            $capacityAnalysis,
            $scheduleAnalysis
        ]);

        return [
            'coaster_id' => $coaster['id'],
            'nazwa' => $coaster['nazwa'],
            'time_metrics' => $timeAnalysis,
            'personnel' => $personnelAnalysis,
            'capacity' => $capacityAnalysis,
            'schedule' => $scheduleAnalysis,
            'overall_status' => $overallStatus,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    private function calculateTimeMetrics(array $coaster, array $wagons): array
    {
        // Oblicz czas operacyjny kolejki
        $startTime = strtotime($coaster['godziny_od']);
        $endTime = strtotime($coaster['godziny_do']);
        $operationalMinutes = ($endTime - $startTime) / 60;

        // PRĘDKOŚĆ JEST TERAZ WSPÓLNA DLA WSZYSTKICH WAGONÓW
        $commonSpeed = $coaster['predkosc']; // Jedna prędkość z tabeli coasters

        // Czas przejazdu jest jednakowy dla wszystkich wagonów
        $travelTime = $coaster['dl_trasy'] / $commonSpeed / 60; // minuty
        $cycleTime = $travelTime + 5; // + 5 minut przerwy
        $cyclesPerDay = floor($operationalMinutes / $cycleTime);

        $wagonMetrics = [];
        $totalCapacity = 0;

        foreach ($wagons as $wagon) {
            // Każdy wagon ma tę samą prędkość i czas przejazdu
            $wagonCapacity = $cyclesPerDay * $wagon['ilosc_miejsc'];
            $totalCapacity += $wagonCapacity;

            $wagonMetrics[] = [
                'wagon_id' => $wagon['id'],
                'seats' => $wagon['ilosc_miejsc'],
                'travel_time' => round($travelTime, 2),
                'cycle_time' => round($cycleTime, 2),
                'cycles_per_day' => $cyclesPerDay,
                'capacity_per_day' => $wagonCapacity
            ];
        }

        return [
            'operational_minutes' => $operationalMinutes,
            'operational_hours' => round($operationalMinutes / 60, 2),
            'common_speed' => $commonSpeed,
            'travel_time' => round($travelTime, 2),
            'cycle_time' => round($cycleTime, 2),
            'cycles_per_day' => $cyclesPerDay,
            'wagons' => $wagonMetrics,
            'total_capacity' => $totalCapacity
        ];
    }


    private function analyzePersonnel(array $coaster, array $wagons): array
    {
        $requiredForCoaster = 1; // 1 osoba na kolejkę
        $requiredForWagons = count($wagons) * 2; // 2 osoby na wagon
        $totalRequired = $requiredForCoaster + $requiredForWagons;
        $available = $coaster['liczba_personelu'];

        $status = 'OK';
        $difference = 0;
        $message = 'Personel wystarczający';

        if ($available < $totalRequired) {
            $status = 'SHORTAGE';
            $difference = $totalRequired - $available;
            $message = "Brakuje {$difference} pracowników";
        } elseif ($available > $totalRequired) {
            $status = 'SURPLUS';
            $difference = $available - $totalRequired;
            $message = "Nadmiar {$difference} pracowników";
        }

        return [
            'required_total' => $totalRequired,
            'required_coaster' => $requiredForCoaster,
            'required_wagons' => $requiredForWagons,
            'available' => $available,
            'difference' => $difference,
            'status' => $status,
            'message' => $message
        ];
    }

    private function analyzeCapacity(array $coaster, array $wagons, array $timeAnalysis): array
    {
        $totalCapacity = $timeAnalysis['total_capacity'];
        $requiredCapacity = $coaster['liczba_klientow'];

        $status = 'OK';
        $difference = 0;
        $message = 'Przepustowość odpowiednia';

        if ($totalCapacity < $requiredCapacity) {
            $status = 'INSUFFICIENT';
            $difference = $requiredCapacity - $totalCapacity;

            // Oblicz ile potrzeba dodatkowych wagonów
            $avgWagonCapacity = count($wagons) > 0 ? $totalCapacity / count($wagons) : 0;
            $additionalWagons = $avgWagonCapacity > 0 ? ceil($difference / $avgWagonCapacity) : 0;
            $additionalPersonnel = $additionalWagons * 2;

            $message = "Niewystarczająca przepustowość. Brakuje {$difference} miejsc. " .
                "Potrzeba {$additionalWagons} dodatkowych wagonów i {$additionalPersonnel} pracowników.";
        } elseif ($totalCapacity > $requiredCapacity * 2) {
            $status = 'EXCESSIVE';
            $difference = $totalCapacity - $requiredCapacity;

            // Oblicz nadmiar wagonów
            $avgWagonCapacity = count($wagons) > 0 ? $totalCapacity / count($wagons) : 0;
            $excessiveWagons = $avgWagonCapacity > 0 ? floor(($difference - $requiredCapacity) / $avgWagonCapacity) : 0;
            $excessivePersonnel = $excessiveWagons * 2;

            $message = "Przepustowość ponad dwukrotnie większa niż potrzeba. " .
                "Nadmiar {$excessiveWagons} wagonów i {$excessivePersonnel} pracowników.";
        }

        return [
            'total_capacity' => $totalCapacity,
            'required_capacity' => $requiredCapacity,
            'difference' => $difference,
            'utilization_percentage' => $requiredCapacity > 0 ? round(($totalCapacity / $requiredCapacity) * 100, 2) : 0,
            'status' => $status,
            'message' => $message
        ];
    }

    private function analyzeSchedule(array $coaster, array $wagons, array $timeAnalysis): array
    {
        $issues = [];
        $status = 'OK';

        foreach ($timeAnalysis['wagons'] as $wagonMetric) {
            $lastPossibleStart = $timeAnalysis['operational_minutes'] - $wagonMetric['travel_time'];

            if ($wagonMetric['cycles_per_day'] > 0) {
                $lastCycleStart = ($wagonMetric['cycles_per_day'] - 1) * $wagonMetric['cycle_time'];

                if ($lastCycleStart + $wagonMetric['travel_time'] > $timeAnalysis['operational_minutes']) {
                    $issues[] = "Wagon ID {$wagonMetric['wagon_id']} może nie zdążyć wrócić przed zamknięciem";
                    $status = 'WARNING';
                }
            }
        }

        return [
            'status' => $status,
            'issues' => $issues,
            'message' => empty($issues) ? 'Harmonogram w porządku' : implode('; ', $issues)
        ];
    }

    private function determineOverallStatus(array $analyses): array
    {
        $statuses = array_column($analyses, 'status');
        $messages = array_filter(array_column($analyses, 'message'));

        if (in_array('INSUFFICIENT', $statuses) || in_array('SHORTAGE', $statuses)) {
            return [
                'status' => 'PROBLEM',
                'level' => 'error',
                'message' => implode('; ', $messages)
            ];
        }

        if (in_array('WARNING', $statuses)) {
            return [
                'status' => 'WARNING',
                'level' => 'warning',
                'message' => implode('; ', $messages)
            ];
        }

        if (in_array('EXCESSIVE', $statuses) || in_array('SURPLUS', $statuses)) {
            return [
                'status' => 'SURPLUS',
                'level' => 'info',
                'message' => implode('; ', $messages)
            ];
        }

        return [
            'status' => 'OK',
            'level' => 'success',
            'message' => 'Wszystko w porządku'
        ];
    }
}
