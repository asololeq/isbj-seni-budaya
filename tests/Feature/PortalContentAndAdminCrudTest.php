<?php

namespace Tests\Feature;

use App\Models\{Announcement, Artwork, Exhibition, Facility, News, StudyProgram, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalContentAndAdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_draft_content_is_not_visible_to_public(): void
    {
        $news = News::factory()->create(['status' => 'draft', 'title' => 'Rahasia']);

        $this->get(route('news.show', $news->slug))->assertStatus(404);
    }

    public function test_admin_can_create_news(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('admin.news.store'), [
            'title' => 'Berita Baru',
            'content' => 'Isi berita.',
            'status' => 'published',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('news', ['title' => 'Berita Baru']);
    }

    public function test_editor_cannot_access_user_management(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->get('/admin/users')->assertStatus(403);
    }

    public function test_slug_not_found_returns_404(): void
    {
        $this->get(route('news.show', 'slug-palsu'))->assertStatus(404);
    }

    public function test_all_main_public_pages_are_accessible(): void
    {
        $routes = [
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/pengumuman',
            '/karya',
            '/pameran',
            '/kontak',
            '/login',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_admin_can_open_dashboard_and_all_crud_views(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $adminPages = [
            '/admin/dashboard',
            '/admin/news',
            '/admin/news/create',
            '/admin/announcements',
            '/admin/announcements/create',
            '/admin/study-programs',
            '/admin/study-programs/create',
            '/admin/facilities',
            '/admin/facilities/create',
            '/admin/artworks',
            '/admin/artworks/create',
            '/admin/exhibitions',
            '/admin/exhibitions/create',
            '/admin/users',
            '/admin/users/create',
        ];

        foreach ($adminPages as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_editor_permissions_follow_prd(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor);

        // Allowed for Editor per PRD
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/news')->assertStatus(200);
        $this->get('/admin/announcements')->assertStatus(200);
        $this->get('/admin/artworks')->assertStatus(200);
        $this->get('/admin/exhibitions')->assertStatus(200);

        // Restricted to Admin only per PRD
        $this->get('/admin/study-programs')->assertStatus(403);
        $this->get('/admin/facilities')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
    }

    public function test_admin_can_upload_artwork_and_duplicate_titles_generate_unique_slugs(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file1 = UploadedFile::fake()->createWithContent('karya-1.png', $tinyPng);
        $file2 = UploadedFile::fake()->createWithContent('karya-2.png', $tinyPng);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Instalasi Cahaya',
            'artist_name' => 'Seniman Satu',
            'category' => 'Instalasi',
            'medium' => 'LED & Akrilik',
            'year' => 2026,
            'description' => 'Karya instalasi ruang.',
            'image' => $file1,
            'is_featured' => '1',
            'status' => 'published',
        ])->assertRedirect(route('admin.artworks.index'));

        $this->post(route('admin.artworks.store'), [
            'title' => 'Instalasi Cahaya',
            'artist_name' => 'Seniman Dua',
            'category' => 'Instalasi',
            'image' => $file2,
            'is_featured' => '0',
            'status' => 'published',
        ])->assertRedirect(route('admin.artworks.index'));

        $first = Artwork::where('artist_name', 'Seniman Satu')->firstOrFail();
        $second = Artwork::where('artist_name', 'Seniman Dua')->firstOrFail();

        $this->assertSame('instalasi-cahaya', $first->slug);
        $this->assertSame('instalasi-cahaya-2', $second->slug);
        $this->assertTrue($first->is_featured);
        $this->assertFalse($second->is_featured);
        Storage::disk('public')->assertExists($first->image);

        // Editing without uploading a new image keeps existing image and can uncheck is_featured
        $this->put(route('admin.artworks.update', $first), [
            'title' => 'Instalasi Cahaya Revisi',
            'artist_name' => 'Seniman Satu',
            'category' => 'Instalasi',
            'is_featured' => '0',
            'status' => 'published',
        ])->assertRedirect(route('admin.artworks.index'));

        $first->refresh();
        $this->assertFalse($first->is_featured);
        $this->assertNotEmpty($first->image);
    }

    public function test_admin_can_manage_users_and_cannot_delete_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@juwuu.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@juwuu.ac.id',
            'role' => 'editor',
        ]);

        // Self-delete must be prevented
        $this->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_published_database_content_renders_on_public_pages_and_filters_work(): void
    {
        $news = News::factory()->create([
            'title' => 'Simposium Estetika Nusantara Baru',
            'status' => 'published',
        ]);
        $draftNews = News::factory()->create([
            'title' => 'Berita Draf Tersembunyi',
            'status' => 'draft',
        ]);
        $announcement = Announcement::factory()->create([
            'title' => 'Edaran Akademik Semester Baru',
            'status' => 'published',
        ]);
        $program = StudyProgram::factory()->create([
            'name' => 'Seni Interaksi Futuristik',
            'status' => 'published',
        ]);
        $facility = Facility::factory()->create([
            'name' => 'Studio Akustik Eksperimental',
            'status' => 'published',
        ]);
        $artwork = Artwork::factory()->create([
            'title' => 'Monolit Cahaya Timur',
            'artist_name' => 'Perupa Uji',
            'category' => 'Instalasi',
            'medium' => 'Baja & Serat Optik',
            'is_featured' => true,
            'status' => 'published',
        ]);
        $exhibition = Exhibition::factory()->create([
            'title' => 'Pameran Arsip Masa Depan',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'status' => 'published',
        ]);

        // Home displays real database records and hides drafts
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Monolit Cahaya Timur')
            ->assertSee('Simposium Estetika Nusantara Baru')
            ->assertSee('Edaran Akademik Semester Baru')
            ->assertSee('Seni Interaksi Futuristik')
            ->assertSee('Studio Akustik Eksperimental')
            ->assertSee('Pameran Arsip Masa Depan')
            ->assertDontSee('Berita Draf Tersembunyi');

        // Public search, filter, and detail pages
        $this->get('/berita?search=Simposium')->assertStatus(200)->assertSee('Simposium Estetika Nusantara Baru');
        $this->get(route('news.show', $news->slug))->assertStatus(200)->assertSee('Simposium Estetika Nusantara Baru');

        $this->get('/pengumuman?search=Edaran')->assertStatus(200)->assertSee('Edaran Akademik Semester Baru');
        $this->get(route('announcements.show', $announcement->slug))->assertStatus(200)->assertSee('Edaran Akademik Semester Baru');

        $this->get('/karya?category=Instalasi')->assertStatus(200)->assertSee('Monolit Cahaya Timur');
        $this->get(route('artworks.show', $artwork->slug))->assertStatus(200)->assertSee('Perupa Uji');

        $this->get('/pameran?waktu=upcoming')->assertStatus(200)->assertSee('Pameran Arsip Masa Depan');
        $this->get(route('exhibitions.show', $exhibition->slug))->assertStatus(200)->assertSee('Pameran Arsip Masa Depan');

        $this->get(route('study-programs.show', $program->slug))->assertStatus(200)->assertSee('Seni Interaksi Futuristik');
        $this->get('/fasilitas')->assertStatus(200)->assertSee('Studio Akustik Eksperimental');
    }
}
