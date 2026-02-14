<?php
/** 
 * Este es un seeder para crear ubicaciones de ejemplo en la base de datos.
 */

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Country;
use App\Models\State;
use App\Models\City;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country = Country::create(['name' => 'Colombia']);
        $state = State::create(['name' => 'Antioquia', 'country_id' => $country->id]);
        City::create(['name' => 'Medellín', 'state_id' => $state->id]);
        City::create(['name' => 'Envigado', 'state_id' => $state->id]);

        $state2 = State::create(['name' => 'Cundinamarca', 'country_id' => $country->id]);
        City::create(['name' => 'Bogotá', 'state_id' => $state2->id]);

        $country2 = Country::create(['name' => 'Estados Unidos']);
        $state3 = State::create(['name' => 'California', 'country_id' => $country2->id]);
        City::create(['name' => 'Los Ángeles', 'state_id' => $state3->id]);
        City::create(['name' => 'San Francisco', 'state_id' => $state3->id]);

        $country3 = Country::create(['name' => 'Peru']);
        $state4 = State::create(['name' => 'Lima', 'country_id' => $country3->id]);
        City::create(['name' => 'Lima', 'state_id' => $state4->id]);

        $state5 = State::create(['name' => 'Huánuco', 'country_id' => $country3->id]);
        City::create(['name' => 'Huánuco', 'state_id' => $state5->id]);
    }
}
