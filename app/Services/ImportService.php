<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BatteryImport;
use App\Imports\SolarPanelImport;
use App\Imports\ConnectorImport;

class ImportService
{
    private array $importMap = [
        'batteries'     => BatteryImport::class,
        'solar_panels'  => SolarPanelImport::class,
        'connectors'    => ConnectorImport::class,
    ];

    public function importData(): array
    {
        $files = Storage::files('imports');
        $results = [];

        foreach ($files as $file) {
            $filename = pathinfo($file, PATHINFO_FILENAME);

            if (!isset($this->importMap[$filename])) {
                $results[] = "SKIP: $filename.csv (unknown file)";
                continue;
            }

            $importer = app($this->importMap[$filename]);

            Excel::import($importer, $file);

            $results[] = "OK: $filename.csv imported";
        }

        return $results;
    }
}
