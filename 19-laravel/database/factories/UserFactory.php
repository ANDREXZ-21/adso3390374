<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender    = fake()->randomElement(['male', 'female']);
        $firstName = $gender === 'male' ? fake()->firstNameMale() : fake()->firstNameFemale();
        $lastName  = fake()->lastName();
        $emailName = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $firstName . '.' . $lastName));
        $emailName = preg_replace('/[^a-z0-9.]/', '', $emailName);

        return [
            'document'          => fake()->numerify('75######'),
            'fullname'          => $firstName . " " . $lastName,
            'gender'            => $gender,
            'birthdate'         => fake()->date('Y-m-d'),
            'photo'             => 'imgs/public/images/' . $gender . '_' . fake()->numberBetween(1, 10) . '.jpg',
            'phone'             => fake()->numerify('320#######'),
            'email'             => $emailName . fake()->unique()->numberBetween(1, 999) . '@example.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'remember_token'    => Str::random(10)
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}