<?php

namespace Tests\Feature;

use App\Models\{User, News};
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
