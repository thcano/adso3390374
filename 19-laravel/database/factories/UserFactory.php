<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    protected array $reservedEmails = [];

    public function definition(): array
    {
        // Faker decide género
        $gender = $this->faker->randomElement(['Male', 'Female']);
        $apiGender = strtolower($gender); // 'male' o 'female'

        $profile = $this->fetchProfile($apiGender);

        if (! $profile) {
            return $this->fallbackDefinition($gender);
        }

        // Extraer datos del perfil
        $firstName = $profile['name']['first'] ?? 'Unknown';
        $lastName = $profile['name']['last'] ?? 'User';
        $fullname = trim("{$firstName} {$lastName}");

        if (preg_match('/\p{Han}/u', $fullname) === 1) {
            $firstName = $this->faker->firstName(strtolower($gender));
            $lastName = $this->faker->lastName();
            $fullname = "{$firstName} {$lastName}";
        }

        // Descargar la foto y guardarla en storage/app/public/photos/users
        $photoPath = $this->downloadPhoto($profile['photo'] ?? null);

        return [
            'document' => $this->uniqueDocument(),
            'fullname' => $fullname,
            'gender' => $gender,
            'birthdate' => $this->faker->dateTimeBetween('1974-01-01', '2004-12-31')->format('Y-m-d'),
            'photo' => $photoPath,
            'phone' => $this->faker->numerify('320#######'),
            'email' => $this->uniqueEmail($profile['email'] ?? strtolower(Str::slug($firstName.'.'.$lastName, '.')).'@mail.com'),
            'email_verified_at' => now(),
            'password' => bcrypt('12345'),
            'remember_token' => Str::random(10),
            'is_active' => true,
            'role' => 'Customer',
        ];
    }

    /**
     * Consulta la API de random-profiles y devuelve un perfil
     */
    private function fetchProfile(string $apiGender): ?array
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => config('services.random_profiles.key'),
            ])
                ->timeout(10)
                ->get(config('services.random_profiles.base_url').'/profiles', [
                    'count' => 1,
                    'gender' => $apiGender,
                    'fields' => 'name,email,identity,photo',
                    'photo_size' => 512,
                    'photo_format' => 'jpg',
                ]);

            if ($response->successful()) {
                return $response->json('profiles.0') ?? $response->json('0');
            }

            logger()->warning('RandomProfiles API falló', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('RandomProfiles API excepción: '.$e->getMessage());
        }

        return null;
    }

    /**
     * Descarga la foto del perfil
     */
    private function downloadPhoto(?string $url): string
    {
        if (! $url) {
            return 'no-photo.webp';
        }

        $directory = 'photos/users';
        if (! Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        try {
            $imageContent = Http::timeout(15)->get($url)->body();
            if ($imageContent) {
                $filename = Str::random(20).'.jpg';
                Storage::disk('public')->put("{$directory}/{$filename}", $imageContent);

                return "{$directory}/{$filename}";
            }
        } catch (\Throwable $e) {
            logger()->error('Error descargando foto: '.$e->getMessage());
        }

        return 'no-photo.webp';
    }

    /**
     * Fallback con Faker
     */
    private function fallbackDefinition(string $gender): array
    {
        $firstName = $this->faker->firstName(strtolower($gender));
        $lastName = $this->faker->lastName();
        $fullname = "{$firstName} {$lastName}";

        return [
            'document' => $this->uniqueDocument(),
            'fullname' => $fullname,
            'gender' => $gender,
            'birthdate' => $this->faker->dateTimeBetween('1974-01-01', '2004-12-31')->format('Y-m-d'),
            'photo' => 'no-photo.webp',
            'phone' => $this->faker->numerify('320#######'),
            'email' => $this->uniqueEmail(strtolower(Str::slug($firstName.'.'.$lastName, '.')).$this->faker->unique()->numberBetween(1, 9999).'@mail.com'),
            'email_verified_at' => now(),
            'password' => bcrypt('12345'),
            'remember_token' => Str::random(10),
            'is_active' => true,
            'role' => 'Customer',
        ];
    }

    private function uniqueDocument(): string
    {
        do {
            $document = $this->faker->unique()->numerify('75######');
        } while (User::query()->where('document', $document)->exists());

        return $document;
    }

    private function uniqueEmail(string $email): string
    {
        if (! isset($this->reservedEmails[$email]) && ! User::query()->where('email', $email)->exists()) {
            $this->reservedEmails[$email] = true;

            return $email;
        }

        $domain = Str::afterLast($email, '@');

        if ($domain === $email) {
            $domain = 'mail.com';
        }

        do {
            $uniqueEmail = Str::uuid().'@'.$domain;
        } while (
            isset($this->reservedEmails[$uniqueEmail])
            || User::query()->where('email', $uniqueEmail)->exists()
        );

        $this->reservedEmails[$uniqueEmail] = true;

        return $uniqueEmail;
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
