<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SalahMark::query()->updateOrCreate(
            ['day_label' => 'Day 1'],
            [
                'day_label' => 'Day 1',
                'prayed_on' => '2026-12-02',
                'fajr_state' => 'on time',
                'dhuhr_state' => 'on time',
                'asr_state' => 'on time',
                'maghrib_state' => 'on time',
                'isha_state' => 'on time',
                'on_time_count' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SalahMark::query()->updateOrCreate(
            ['day_label' => 'Day 2'],
            [
                'day_label' => 'Day 2',
                'prayed_on' => '2026-12-03',
                'fajr_state' => 'made up',
                'dhuhr_state' => 'made up',
                'asr_state' => 'made up',
                'maghrib_state' => 'made up',
                'isha_state' => 'made up',
                'on_time_count' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SalahMark::query()->updateOrCreate(
            ['day_label' => 'Day 3'],
            [
                'day_label' => 'Day 3',
                'prayed_on' => '2026-12-04',
                'fajr_state' => 'missed',
                'dhuhr_state' => 'missed',
                'asr_state' => 'missed',
                'maghrib_state' => 'missed',
                'isha_state' => 'missed',
                'on_time_count' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Salahstreak Masjid',
                'reach' => 'desk1@prayer-streak-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Salahstreak Masjid',
                'reach' => 'desk2@prayer-streak-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Salahstreak Masjid',
                'reach' => 'desk3@prayer-streak-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
