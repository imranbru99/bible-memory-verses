<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MemoryVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 1'],
            [
                'verse_ref' => 'Verse 1',
                'clean_on' => '2026-12-02',
                'translation' => 'kjv',
                'attempts' => 3,
                'clean' => true,
                'pack_name' => 'Pack 1',
                'stumble' => 'Notes for where you stumbled on record 1.'
            ]
        );
        \App\Models\MemoryVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 2'],
            [
                'verse_ref' => 'Verse 2',
                'clean_on' => '2026-12-03',
                'translation' => 'esv',
                'attempts' => 7,
                'clean' => false,
                'pack_name' => 'Pack 2',
                'stumble' => 'Notes for where you stumbled on record 2.'
            ]
        );
        \App\Models\MemoryVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 3'],
            [
                'verse_ref' => 'Verse 3',
                'clean_on' => '2026-12-04',
                'translation' => 'niv',
                'attempts' => 11,
                'clean' => true,
                'pack_name' => 'Pack 3',
                'stumble' => 'Notes for where you stumbled on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Heartverse Ministry',
                'reach' => 'desk1@bible-memory-verses.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Heartverse Ministry',
                'reach' => 'desk2@bible-memory-verses.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Heartverse Ministry',
                'reach' => 'desk3@bible-memory-verses.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
