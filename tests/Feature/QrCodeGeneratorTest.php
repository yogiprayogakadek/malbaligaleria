<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QrCodeGeneratorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'superuser']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'hr']);
        $this->seed(PermissionSeeder::class);
    }

    public function test_qr_generator_is_limited_to_admin_and_superuser(): void
    {
        $this->get(route('admin.qr-code.index'))->assertRedirect(route('login'));

        $hr = $this->userWithRole('hr');
        $this->actingAs($hr)->get(route('admin.qr-code.index'))->assertForbidden();

        $admin = $this->userWithRole('admin');
        $this->actingAs($admin)
            ->get(route('admin.qr-code.index'))
            ->assertOk()
            ->assertSee('QR Code Generator');
    }

    public function test_qr_content_and_format_are_validated(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), ['content' => '', 'format' => 'preview'])
            ->assertSessionHasErrors('content');

        $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), [
                'content' => str_repeat('a', 2001),
                'format' => 'preview',
            ])
            ->assertSessionHasErrors('content');

        $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), ['content' => 'MBG', 'format' => 'pdf'])
            ->assertSessionHasErrors('format');
    }

    public function test_svg_preview_and_download_embed_the_fixed_logo(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), [
                'content' => 'https://malbaligaleria.com/facilities',
                'format' => 'preview',
            ])
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('data:image/png;base64,', false);

        $response = $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), [
                'content' => 'https://malbaligaleria.com/facilities',
                'format' => 'svg',
            ]);

        $response->assertOk()->assertDownload('mbg-qr-code.svg');
        $this->assertStringContainsString('image/svg+xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('data:image/png;base64,', $response->getContent());
    }

    public function test_png_download_has_the_correct_signature_and_headers(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->post(route('admin.qr-code.generate'), [
                'content' => 'MBG visitor information',
                'format' => 'png',
            ]);

        $response->assertOk()->assertDownload('mbg-qr-code.png');
        $this->assertSame('image/png', $response->headers->get('Content-Type'));
        $this->assertSame("\x89PNG\r\n\x1a\n", substr($response->getContent(), 0, 8));
    }

    public function test_generator_does_not_create_qr_history_storage(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post(route('admin.qr-code.generate'), [
            'content' => 'Stateless QR',
            'format' => 'preview',
        ])->assertOk();

        $this->assertFalse(Schema::hasTable('qr_codes'));
        $this->assertFalse(Schema::hasTable('qr_code_histories'));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
