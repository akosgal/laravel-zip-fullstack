<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\County;
use App\Models\City;

class CountiesCitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    private string $csvPath;

    public function __construct()
    {
        $this->csvPath = database_path('seeders/data/iranyitoszamok.csv');
    }

    public function run(): void
    {
        if (! file_exists($this->csvPath)) {
            $this->command?->error("File not found: {$this->csvPath}");
            return;
        }

        $now = Carbon::now();

        // Wrap everything in one transaction for integrity & speed
        DB::transaction(function () use ($now) {
            // Cache existing counties to avoid duplicates: [name => id]
            $countyMap = DB::table('counties')->pluck('id', 'name')->all();

            $countyAliases = [
                // 'Csongrád' => 'Csongrád-Csanád',
            ];

            $handle = fopen($this->csvPath, 'r');

            if ($handle === false) {
                $this->command?->error("Unable to open CSV: {$this->csvPath}");
                return;
            }

            $delimiter = ';';

            $batch = [];
            $batchSize = 1000;

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                // Expect at least 3 columns: [0]=postal_code, [1]=city, [2]=county, + optional empties
                if (count($row) < 2) {
                    continue;
                }

                $postal = isset($row[0]) ? trim((string) $row[0]) : '';
                $city   = isset($row[1]) ? trim((string) $row[1]) : '';
                $county = isset($row[2]) ? trim((string) $row[2]) : '';

                // Skip headers / blank lines: first col must be numeric postal code
                if (!is_numeric($postal) || $city === '') {
                    continue;
                }

                if ($county === '' && strcasecmp($city, 'Budapest') === 0) {
                    $county = 'Budapest';
                }

                // Normalize county via alias map if defined
                if ($county !== '' && isset($countyAliases[$county])) {
                    $county = $countyAliases[$county];
                }

                if (!isset($countyMap[$county])) {
                    $countyId = DB::table('counties')->insertGetId([
                        'name'       => $county,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $countyMap[$county] = $countyId;
                } else {
                    $countyId = $countyMap[$county];
                }

                $batch[] = [
                    'postal_code' => (int) $postal,
                    'name'        => $city,
                    'county_id'   => $countyId,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];

                if (count($batch) >= $batchSize) {
                    $this->upsertCities($batch);
                    $batch = [];
                }
            }

            fclose($handle);

            if (!empty($batch)) {
                $this->upsertCities($batch);
            }
        });
    }

    private function upsertCities(array $rows): void
    {
        $unique = [];
        foreach ($rows as $r) {
            $key = $r['postal_code'].'|'.$r['name'];
            $unique[$key] = $r;
        }

        // Prefer idempotent UPSERT
        DB::table('cities')->upsert(
            array_values($unique),
            ['postal_code', 'name'],
            ['county_id', 'updated_at']
        );
    }
}