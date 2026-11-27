<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar fotos anteriores
        $photoDir = 'photos/users';

        if (Storage::disk('public')->exists($photoDir)) {
            Storage::disk('public')->deleteDirectory($photoDir);
        }
        // Recrear la carpeta
        Storage::disk('public')->makeDirectory($photoDir);

        // Add a record with Eloquent ORM
        $user = new User;
        $user->document  = 75123121;
        $user->fullname  = "Eric Cartman";
        $user->gender    = "Male";
        $user->birthdate = "1997-07-01";
        $user->phone     = "3101231200";
        $user->email     = "ericc@mail.com";
        $user->password  = bcrypt("ericc@mail.com");
        $user->role      = "Admin";
        $user->save();

        // Add a record with Array
        DB::table("users")->insert([
            "document"   => 75123120,
            "fullname"   => "Katy Perry",
            "gender"     => "Female",
            "birthdate"  => "1984-10-25",
            "phone"      => "3101231211",
            "email"      => "katyp@mail.com",
            "password"   => bcrypt("katyp@mail.com"),
            "created_at" => now(),
            "updated_at" => now(),
        ]);
    }
}
