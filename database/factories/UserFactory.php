<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
        return [
            'name' => "Kiee",
            'email' => 'manager@sol.com',
            'email_verified_at' => now(),
            'phone' => '971553307693',
            'password' =>  Hash::make('solmanager00'),
            'remember_token' => Str::random(10),
            'email_verified_at' => Carbon::now(),
            'role' => 'manager',
            'account_id' => 'SOL-MANAGER',
            'balance' => 70000,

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
