<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PauriPack::query()->updateOrCreate(
            ['bani_part' => 'Bani part 1'],
            [
                'bani_part' => 'Bani part 1',
                'clean_on' => '2026-12-02',
                'listener_name' => 'Listener 1',
                'pauris' => 3,
                'clean' => true,
                'attempts' => 3,
                'stumble' => 'Notes for where you stumbled on record 1.'
            ]
        );
        \App\Models\PauriPack::query()->updateOrCreate(
            ['bani_part' => 'Bani part 2'],
            [
                'bani_part' => 'Bani part 2',
                'clean_on' => '2026-12-03',
                'listener_name' => 'Listener 2',
                'pauris' => 7,
                'clean' => false,
                'attempts' => 7,
                'stumble' => 'Notes for where you stumbled on record 2.'
            ]
        );
        \App\Models\PauriPack::query()->updateOrCreate(
            ['bani_part' => 'Bani part 3'],
            [
                'bani_part' => 'Bani part 3',
                'clean_on' => '2026-12-04',
                'listener_name' => 'Listener 3',
                'pauris' => 11,
                'clean' => true,
                'attempts' => 11,
                'stumble' => 'Notes for where you stumbled on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Paurimemory Gurdwara',
                'reach' => 'desk1@gurbani-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Paurimemory Gurdwara',
                'reach' => 'desk2@gurbani-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Paurimemory Gurdwara',
                'reach' => 'desk3@gurbani-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
