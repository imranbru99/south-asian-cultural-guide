<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Iftar spreads'],
            [
                'title' => 'Iftar spreads',
                'happened_on' => 'Ramadan evenings',
                'place' => 'South Asian Muslim homes',
                'summary' => 'Dates, fruit, and a savoury the family knows. Pakistani, Bangladeshi, and Hyderabadi tables are not the same.',
                'practice' => 'The fast opens at the local maghrib, not at a printed minute from another city.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Sari drape'],
            [
                'title' => 'Sari drape',
                'happened_on' => 'A wedding or a puja',
                'place' => 'South Asia',
                'summary' => 'Nivi, seedha pallu, and the Bengali drape are different. A sari is not one fold.',
                'practice' => 'Ask which drape the occasion wants.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Birbal at the court'],
            [
                'title' => 'Birbal at the court',
                'happened_on' => 'A children\'s tale',
                'place' => 'North India',
                'summary' => 'A witty minister at Akbar\'s court. The jokes are told, not archived as minutes.',
                'practice' => 'Pick one short public joke. Do not add a moral the story does not have.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A raga hour'],
            [
                'title' => 'A raga hour',
                'happened_on' => 'Time of day',
                'place' => 'Hindustani and Carnatic',
                'summary' => 'A raga belongs to a time and a system. Hindustani and Carnatic are not one scale.',
                'practice' => 'Write the raga, the tala, and the gharana or the composer. Do not upload the recording.',
                'source' => 'Music practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Boishakh greeting'],
            [
                'title' => 'Boishakh greeting',
                'happened_on' => 'শুভ নববর্ষ',
                'place' => 'Bengali',
                'summary' => 'Shubho noboborsho. Said at Pohela Boishakh.',
                'practice' => 'Script and sound both belong on the card.',
                'source' => 'Everyday Bengali',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Saat phere and a nikah'],
            [
                'title' => 'Saat phere and a nikah',
                'happened_on' => 'Not the same wedding',
                'place' => 'South Asia',
                'summary' => 'Seven steps around a fire are a Hindu rite. A nikah is a Muslim contract. Anand Karaj is Sikh. They do not combine because the guest list does.',
                'practice' => 'Store the rite the couple named.',
                'source' => 'Wedding custom',
            ]
        );
    }
}
