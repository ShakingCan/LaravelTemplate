<?php

namespace Database\Seeders;

use App\Models\OfficerPosition;
use Illuminate\Database\Seeder;

/**
 * Starter list taken from the requirements document (president, vice presidents, secretary,
 * treasurer, auditor, year-level representatives, multimedia team). Duties and eligibility are
 * left blank on purpose: fill them in from your bylaws on the Officer Positions page.
 *
 *   php artisan db:seed --class=OfficerPositionSeeder
 */
class OfficerPositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['President', 1, 'President', 1],
            ['Vice President', 2, 'VP', 2],
            ['Secretary', 3, 'Officer', 1],
            ['Treasurer', 4, 'Treasurer', 1],
            ['Auditor', 5, 'Officer', 1],
            ['Year Level Representative', 6, 'Officer', 4],
            ['Multimedia Head', 7, 'Officer', 1],
        ];

        foreach ($positions as [$title, $order, $role, $seats]) {
            OfficerPosition::firstOrCreate(['title' => $title], [
                'sort_order' => $order, 'system_role' => $role, 'max_holders' => $seats, 'is_active' => true,
            ]);
        }
    }
}
