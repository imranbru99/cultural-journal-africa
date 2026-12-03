<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ask before you photograph'],
            [
                'title' => 'Ask before you photograph',
                'happened_on' => 'A person, a rite',
                'place' => 'Everywhere on this desk',
                'summary' => 'A festival is not a zoo. A face, a shrine, and a child\'s dance need a yes.',
                'practice' => 'No yes, no picture.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A naming ceremony'],
            [
                'title' => 'A naming ceremony',
                'happened_on' => 'The eighth day or the family\'s day',
                'place' => 'Yoruba, Akan, and others',
                'summary' => 'Yoruba naming and Akan outdooring are different rites on different days.',
                'practice' => 'Store the people named on the card, not a merged script.',
                'source' => 'Family rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Timkat'],
            [
                'title' => 'Timkat',
                'happened_on' => '19 January',
                'place' => 'Ethiopia',
                'summary' => 'Ethiopian Orthodox Epiphany. 2026 is not a Gregorian leap year, so the usual date is 19 January. Tabots are carried to water.',
                'practice' => 'Name the church. This is not a festival of West Africa.',
                'source' => 'Ethiopian calendar custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kaapse Klopse'],
            [
                'title' => 'Kaapse Klopse',
                'happened_on' => '2 January',
                'place' => 'Cape Town',
                'summary' => 'The minstrel parade through the Bo-Kaap and the city. Satin suits and a drum.',
                'practice' => 'It belongs to Cape Town\'s history, including slavery and the Tweede Nuwe Jaar. Do not call it a generic African dance.',
                'source' => 'Cape Town public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Homowo'],
            [
                'title' => 'Homowo',
                'happened_on' => 'Harvest, by the Ga calendar',
                'place' => 'Accra',
                'summary' => 'The Ga harvest festival. Kpokpoi is the food. The date is set by the Ga traditional council, not by a January planner.',
                'practice' => 'Write Homowo only for Ga families. Do not schedule it for Lagos.',
                'source' => 'Ga custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Eid durbar'],
            [
                'title' => 'Eid durbar',
                'happened_on' => 'The days after Eid',
                'place' => 'Northern Nigerian emirates',
                'summary' => 'Horsemen and the emir\'s procession in cities such as Kano. It is emirate pageantry, not a national dance of Nigeria.',
                'practice' => 'Name the emirate.',
                'source' => 'Emirate custom',
            ]
        );
    }
}
