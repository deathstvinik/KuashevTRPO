<?php
namespace App\Repositories;
class DatasetRepository {
    public function __construct(private string $directory) {}
    public function architectureChecklist(): array { return $this->readCsv($this->directory . '/architecture_checklist.csv'); }
    public function routeTests(): array { return $this->readCsv($this->directory . '/route_tests.csv'); }
    public function securityCases(): array { return json_decode(file_get_contents($this->directory . '/security_cases.json'), true) ?? []; }
    private function readCsv(string $file): array {
        $result = []; $handle = fopen($file, 'r');
        if ($handle === false) return [];
        $header = fgetcsv($handle, 0, ';');
        if ($header === false) { fclose($handle); return []; }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            if (count($row) === count($header)) $result[] = array_combine($header, $row);
        }
        fclose($handle); return $result;
    }
}
