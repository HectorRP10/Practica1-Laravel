<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class AlumnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('alumnos')->insert([
            [
                'nombre' => 'Juan',
                'telefono' => '123456789',
                'edad' => 20,
                'password' => Hash::make('1234'),
                'email' => 'juan@test.com',
                'sexo' => 'M'
            ],
             [
                'nombre' => 'Sara',
                'telefono' => '12341234',
                'edad' => 21,
                'password' => Hash::make('1234'),
                'email' => 'sara@test.com',
                'sexo' => 'F'
            ],
             [
                'nombre' => 'Carmen',
                'telefono' => '12341234',
                'edad' => 20,
                'password' => Hash::make('1234'),
                'email' => 'carmen@test.com',
                'sexo' => 'F'
            ],
             [
                'nombre' => 'Rafael',
                'telefono' => '123456789',
                'edad' => 20,
                'password' => Hash::make('1234'),
                'email' => 'rafael@test.com',
                'sexo' => 'M'
            ],
            [
                'nombre' => 'Maria',
                'telefono' => null,
                'edad' => 22,
                'password' => Hash::make('1234'),
                'email' => 'maria@test.com',
                'sexo' => 'F'
            ]
        ]);
    }
}
