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
        $username = fake()->unique()->userName();

        return [
            'provider'         => 'sahaja_id',
            'provider_user_id' => (string) fake()->unique()->numberBetween(1000, 999999),
            'username'         => $username,
            'sahaja_email'     => $username . '@sahaja-ai.my.id',
            'name'             => fake()->name(),
            'email'            => fake()->unique()->safeEmail(),
            'avatar'           => null,
            'is_admin'         => false,
            'is_banned'        => false,
            'remember_token'   => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['is_admin' => true]);
    }
}
