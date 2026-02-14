<?php
/**
*Es una semilla (seeder) para crear un usuario administrador por defecto en la base de datos.
*/
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\City;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar una ciudad existente (por ejemplo, Medellín)
        $city = City::where('name', 'Medellín')->first();

        User::create([
            'user_id' => 1, // user_id único numérico
            'cedula' => '12345678901', // 11 caracteres
            'name' => 'Administrador',
            'email' => 'admin@almerco.com',
            'password' => Hash::make('Admin123!'), // cumple requisitos: mayúscula, número, especial
            'celular' => '3001234567', // 10 dígitos
            'fecha_nacimiento' => '1985-01-01', // mayor de 18 años
            'city_id' => $city->id ?? 1, // si no existe, asigna 1
            'email_verified_at' => now(), //opcional
            'is_admin' => true, // marca como administrador
        ]);
    }
}
