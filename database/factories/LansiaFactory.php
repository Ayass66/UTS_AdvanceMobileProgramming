<?php

namespace Database\Factories;

use App\Models\Lansia;
use Illuminate\Database\Eloquent\Factories\Factory;

class LansiaFactory extends Factory
{
    protected $model = Lansia::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'nik' => $this->faker->numerify('################'),
            'tanggal_lahir' => $this->faker->date('Y-m-d'),
            'umur' => $this->faker->numberBetween(60, 100),
            'alamat' => $this->faker->address(),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
            'status' => 'MENUNGGU',
        ];
    }
}
