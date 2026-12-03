<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Zongzi'],
            [
                'title' => 'Zongzi',
                'happened_on' => '19 June 2026',
                'place' => 'China',
                'summary' => 'Glutinous rice wrapped in leaves for the Dragon Boat Festival. Sweet and savoury styles both exist.',
                'practice' => 'Do not publish one provincial filling as the national recipe.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hanfu and qipao'],
            [
                'title' => 'Hanfu and qipao',
                'happened_on' => 'Worn at festivals',
                'place' => 'China',
                'summary' => 'Hanfu is a modern wearing of historical dress. The qipao is a 20th-century garment. They are not the same robe.',
                'practice' => 'Rent from a shop that names the dynasty or the decade. Do not caption both as ancient.',
                'source' => 'Museum labels and dress history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Chang\'e'],
            [
                'title' => 'Chang\'e',
                'happened_on' => 'Mid-Autumn story',
                'place' => 'China',
                'summary' => 'A woman who flies to the moon. Told to children with the mooncake, not as a scripture.',
                'practice' => 'Retell it in a few sentences of your own. Do not paste a copyrighted picture book.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nian'],
            [
                'title' => 'Nian',
                'happened_on' => 'Spring Festival story',
                'place' => 'China',
                'summary' => 'The beast kept away by noise and the colour red. One telling of why doors turn red.',
                'practice' => 'Say it is a story. Families do not all tell it.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Guqin'],
            [
                'title' => 'Guqin',
                'happened_on' => 'Scholar\'s zither',
                'place' => 'China',
                'summary' => 'A seven-string zither with a written repertoire. Playing it is a studied art, not background music for a shop.',
                'practice' => 'Name the piece and the player if you record a note. Do not upload a commercial recording.',
                'source' => 'Instrument history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jingju'],
            [
                'title' => 'Jingju',
                'happened_on' => 'Opera archive',
                'place' => 'Beijing and beyond',
                'summary' => 'Peking opera: sheng, dan, jing, chou. The painted face is a role, not a costume party.',
                'practice' => 'Archive the play, the role, and the company. Do not store a bootleg.',
                'source' => 'Opera reference',
            ]
        );
    }
}
