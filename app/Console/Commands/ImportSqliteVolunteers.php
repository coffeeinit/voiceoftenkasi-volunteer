<?php

namespace App\Console\Commands;

use App\Models\Volunteer;
use Illuminate\Console\Command;
use PDO;

class ImportSqliteVolunteers extends Command
{
    protected $signature = 'volunteers:import-sqlite {path : Path to the old volunteer_database.db file}';

    protected $description = 'Import volunteers from the legacy PHP/SQLite app (idempotent by registration_id)';

    public function handle(): int
    {
        $path = $this->argument('path');

        if (! file_exists($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $pdo = new PDO('sqlite:'.$path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $rows = $pdo->query('SELECT * FROM volunteers')->fetchAll(PDO::FETCH_ASSOC);

        $created = 0;
        $updated = 0;

        foreach ($rows as $row) {
            $data = [
                'first_name' => $row['first_name'] ?? '',
                'last_name' => $row['last_name'] ?? '',
                'dob' => $this->parseDate($row['dob'] ?? null),
                'email' => $row['email'] ?? null,
                'blood_group' => $row['blood_group'] ?? '',
                'contact_no' => $row['contact_no'] ?? '',
                'whatsapp_no' => $row['whatsapp_no'] ?? '',
                'qualification' => $row['qualification'] ?? '',
                'occupation' => $row['occupation'] ?? '',
                'address1' => $row['address1'] ?? '',
                'address2' => $row['address2'] ?? null,
                'city' => $row['city'] ?? '',
                'state' => $row['state'] ?? '',
                'zip' => $row['zip'] ?? '',
                'donate' => $row['donate'] ?? 'No',
                'days' => $this->splitList($row['days'] ?? ''),
                'interests' => $this->splitList($row['interests'] ?? ''),
                'motto' => $row['motto'] ?? '',
                'travel_km' => $row['travel_km'] ?? null,
                'preferred_locations' => $this->splitList($row['preferred_locations'] ?? ''),
                'instagram' => $row['instagram'] ?? null,
                'facebook' => $row['facebook'] ?? null,
                'twitter' => $row['twitter'] ?? null,
                'linkedin' => $row['linkedin'] ?? null,
                'social_repost' => $row['social_repost'] ?? null,
                'status' => $row['status'] ?? 'active',
            ];

            $volunteer = Volunteer::updateOrCreate(
                ['registration_id' => $row['registration_id']],
                $data
            );

            $volunteer->wasRecentlyCreated ? $created++ : $updated++;
        }

        $this->info(sprintf('Imported %d rows: %d created, %d updated.', count($rows), $created, $updated));

        return self::SUCCESS;
    }

    private function splitList(?string $value): array
    {
        if (! $value) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    private function parseDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date !== false) {
                return $date->format('Y-m-d');
            }
        }

        return null;
    }
}
