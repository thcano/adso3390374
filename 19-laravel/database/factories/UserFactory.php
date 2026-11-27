<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserFactory extends Factory
{

    protected static ?string $password;
    public function definition(): array
    {
        // 1. Faker decide el género
        $gender = $this->faker->randomElement(['Male', 'Female']);

        // minúscula
        $genderForFaker = strtolower($gender);

        // 2. Faker genera nombre basado en género

        $firstName = $this->faker->firstName($genderForFaker);
        $lastName = $this->faker->lastName();
        $fullname = "{$firstName} {$lastName}";

        // 3. Email sobre el nombre

        $email = strtolower(Str::slug($firstName . '.' . $lastName, '.'))
            . $this->faker->unique()->numberBetween(1, 9999)
            . '@gmail.com';

        // 4. Fecha de nacimiento (1974 - 2004)
        $birthdate = $this->faker->dateTimeBetween('1974-01-01', '2004-12-31')->format('Y-m-d');

        // 5. Foto según género
        $photoPath = $this->downloadPixelArtAvatar($fullname, $gender);

        return [
            'document'          => $this->faker->unique()->numerify('75######'),
            'fullname'          => $fullname,
            'gender'            => $gender,
            'birthdate'         => $birthdate,
            'photo'             => $photoPath,
            'phone'             => $this->faker->numerify('320#######'),
            'email'             => $email,
            'email_verified_at' => now(),
            'password'          => bcrypt('12345')
        ];
    }
    private function downloadPixelArtAvatar(string $seed, string $gender): string
    {
        $url = "https://api.dicebear.com/11.x/pixel-art/svg?seed=" . urlencode($seed);

        $filename = Str::random(20) . '.svg';
        $directory = 'photos/users';

        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        try {
            $svgContent = file_get_contents($url);
            if ($svgContent !== false) {
                Storage::disk('public')->put("{$directory}/{$filename}", $svgContent);
                return "photos/users/{$filename}";
            }
        } catch (\Exception $e) {
        }

        return 'no-photo.webp';
    }
    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
