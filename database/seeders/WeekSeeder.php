<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Week;

class WeekSeeder extends Seeder
{
    public function run(): void
    {
        $weeks = [
            ['name' => 'Kampweek 1', 'slug' => '1', 'start_date' => '4 juli', 'end_date' => '11 juli', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 2', 'slug' => '2', 'start_date' => '11 juli', 'end_date' => '18 juli', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 3', 'slug' => '3', 'start_date' => '18 juli', 'end_date' => '25 juli', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 4', 'slug' => '4', 'start_date' => '25 juli', 'end_date' => '1 augustus', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 5', 'slug' => '5', 'start_date' => '1 augustus', 'end_date' => '8 augustus', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 6', 'slug' => '6', 'start_date' => '8 augustus', 'end_date' => '15 augustus', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 7', 'slug' => '7', 'start_date' => '15 augustus', 'end_date' => '22 augustus', 'password' => Hash::make('kamp123')],
            ['name' => 'Kampweek 8', 'slug' => '8', 'start_date' => '22 augustus', 'end_date' => '29 augustus', 'password' => Hash::make('kamp123')],
            ['name' => 'Meikampen', 'slug' => 'meikampen', 'start_date' => '27 april', 'end_date' => '1 mei', 'password' => Hash::make('kamp123')],
            ['name' => 'Herfstkampen', 'slug' => 'herfstkampen', 'start_date' => '12 oktober', 'end_date' => '16 oktober', 'password' => Hash::make('kamp123')],
        ];

        foreach ($weeks as $week) {
            Week::create($week);
        }
    }
}