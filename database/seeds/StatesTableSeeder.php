<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('states')->insert([
            ['id' => 'AS', 'iso' => 'AGU', 'name' => 'Aguascalientes'],
            ['id' => 'BC', 'iso' => 'BCN', 'name' => 'Baja California'],
            ['id' => 'BS', 'iso' => 'BCS', 'name' => 'Baja California Sur'],
            ['id' => 'CC', 'iso' => 'CAM', 'name' => 'Campeche'],
            ['id' => 'CS', 'iso' => 'CHP', 'name' => 'Chiapas'],
            ['id' => 'CH', 'iso' => 'CHH', 'name' => 'Chihuahua'],
            ['id' => 'DF', 'iso' => 'CMX', 'name' => 'Ciudad de México'],
            ['id' => 'CL', 'iso' => 'COA', 'name' => 'Coahuila'],
            ['id' => 'CM', 'iso' => 'COL', 'name' => 'Colima'],
            ['id' => 'DG', 'iso' => 'DUR', 'name' => 'Durango'],
            ['id' => 'GT', 'iso' => 'GUA', 'name' => 'Guanajuato'],
            ['id' => 'GR', 'iso' => 'GRO', 'name' => 'Guerrero'],
            ['id' => 'HG', 'iso' => 'HID', 'name' => 'Hidalgo'],
            ['id' => 'JC', 'iso' => 'JAL', 'name' => 'Jalisco'],
            ['id' => 'MC', 'iso' => 'MEX', 'name' => 'México'],
            ['id' => 'MN', 'iso' => 'MIC', 'name' => 'Michoacán'],
            ['id' => 'MS', 'iso' => 'MOR', 'name' => 'Morelos'],
            ['id' => 'NT', 'iso' => 'NAY', 'name' => 'Nayarit'],
            ['id' => 'NL', 'iso' => 'NLE', 'name' => 'Nuevo León'],
            ['id' => 'OC', 'iso' => 'OAX', 'name' => 'Oaxaca'],
            ['id' => 'PL', 'iso' => 'PUE', 'name' => 'Puebla'],
            ['id' => 'QO', 'iso' => 'QUE', 'name' => 'Querétaro'],
            ['id' => 'QR', 'iso' => 'ROO', 'name' => 'Quintana Roo'],
            ['id' => 'SP', 'iso' => 'SLP', 'name' => 'San Luis Potosí'],
            ['id' => 'SL', 'iso' => 'SIN', 'name' => 'Sinaloa'],
            ['id' => 'SR', 'iso' => 'SON', 'name' => 'Sonora'],
            ['id' => 'TC', 'iso' => 'TAB', 'name' => 'Tabasco'],
            ['id' => 'TS', 'iso' => 'TAM', 'name' => 'Tamaulipas'],
            ['id' => 'TL', 'iso' => 'TLA', 'name' => 'Tlaxcala'],
            ['id' => 'VZ', 'iso' => 'VER', 'name' => 'Veracruz'],
            ['id' => 'YN', 'iso' => 'YUC', 'name' => 'Yucatán'],
            ['id' => 'ZS', 'iso' => 'ZAC', 'name' => 'Zacatecas'],
        ]);
    }
}
