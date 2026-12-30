<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\News;
use App\Models\Announcement;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin user from .env
        $adminEmail = env('ADMIN_EMAIL', 'admin@juwuu.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator JUWUU',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Editor user
        $editor = User::updateOrCreate(
            ['email' => 'editor@juwuu.ac.id'],
            [
                'name' => 'Editor Konten',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        // 3. Study Programs
        if (StudyProgram::count() === 0) {
            StudyProgram::factory(6)->create();
        }

        // 4. Facilities
        if (Facility::count() === 0) {
            Facility::factory(5)->create();
        }

        // 5. News
        if (News::count() === 0) {
            News::factory(8)->create([
                'user_id' => $editor->id,
            ]);
        }

        // 6. Announcements
        if (Announcement::count() === 0) {
            Announcement::factory(5)->create([
                'user_id' => $admin->id,
            ]);
        }

        // 7. Artworks (tabel artworks secara persis)
        if (Artwork::count() === 0) {
            Artwork::factory(12)->create([
                'user_id' => $editor->id,
            ]);
        }

        // 8. Exhibitions (tabel exhibitions secara persis)
        if (Exhibition::count() === 0) {
            Exhibition::factory(6)->create([
                'user_id' => $admin->id,
            ]);
        }
    }
}
