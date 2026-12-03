<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A greeting'],
            [
                'title' => 'A greeting',
                'happened_on' => 'السلام عليكم',
                'place' => 'Arabic',
                'summary' => 'As-salamu alaykum. The reply is wa alaykum as-salam.',
                'practice' => 'Use it as a greeting, not as a decoration on a menu.',
                'source' => 'Everyday Arabic',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The right hand'],
            [
                'title' => 'The right hand',
                'happened_on' => 'Food and gifts',
                'place' => 'Many houses',
                'summary' => 'The right hand gives and eats where that is the custom. The left is not an insult in every country, but it is a mistake at some tables.',
                'practice' => 'Watch the host for one minute before you reach.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A courtyard house'],
            [
                'title' => 'A courtyard house',
                'happened_on' => 'The old city',
                'place' => 'Fez, Tunis, Damascus, Yazd',
                'summary' => 'These medinas are not one postcard. Each has its own craft street.',
                'practice' => 'Name the city in the caption.',
                'source' => 'Public places',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Zellige and gypsum'],
            [
                'title' => 'Zellige and gypsum',
                'happened_on' => 'Pattern',
                'place' => 'Morocco and the Gulf differ',
                'summary' => 'Cut tile in Fez is not the gypsum carving of the Gulf.',
                'practice' => 'Credit the city of the workshop.',
                'source' => 'Craft custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A nikah and a sofreh'],
            [
                'title' => 'A nikah and a sofreh',
                'happened_on' => 'Two contracts',
                'place' => 'Muslim weddings',
                'summary' => 'A nikah is the contract. An Iranian sofreh aghd is a ceremonial spread. A Moroccan amaria procession is something else again.',
                'practice' => 'Store the rite the family named.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hospitality tea is not a cure'],
            [
                'title' => 'Hospitality tea is not a cure',
                'happened_on' => 'Mint, sage, or cardamom',
                'place' => 'Houses differ',
                'summary' => 'Tea is how a guest is received. It is not a prescription.',
                'practice' => 'This desk does not treat illness.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
    }
}
