<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        $nim = 'A11.2024.' . fake()->unique()->numerify('#####');

        return [
            'nama' => fake()->name(),
            'nim_nip' => $nim,
            'email' => strtolower(str_replace('.', '', $nim)) . '@mhs.dinus.ac.id',
            'password' => 'password',
            'no_whatsapp' => '08' . fake()->numerify('##########'),
            'peran' => 'mahasiswa',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['peran' => 'admin', 'email' => fake()->unique()->userName() . '@dinus.ac.id']);
    }
}
