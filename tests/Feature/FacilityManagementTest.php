<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FacilityManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Role::firstOrCreate(['name' => 'superuser']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'hr']);
        $this->seed(PermissionSeeder::class);
    }

    public function test_facility_routes_are_guarded_by_the_permission_matrix(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->getJson(route('admin.facilities.index'))
            ->assertForbidden();

        $admin->givePermissionTo('view facilities');

        $this->actingAs($admin)
            ->getJson(route('admin.facilities.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->facilityPayload())
            ->assertForbidden();
    }

    public function test_superuser_can_manage_media_status_and_recycle_bin_lifecycle(): void
    {
        $superuser = $this->userWithRole('superuser');
        $firstImage = UploadedFile::fake()->image('wheelchair.jpg', 720, 480);

        $this->actingAs($superuser)
            ->post(route('admin.facilities.store'), $this->facilityPayload(['image' => $firstImage]))
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::firstOrFail();
        $oldPath = $facility->image_path;
        Storage::disk('public')->assertExists($oldPath);
        $this->assertDatabaseHas('facilities', [
            'name' => 'Wheelchair',
            'caption' => 'Available for visitors who need mobility support.',
            'location' => 'Information Counter',
            'sort_order' => 2,
            'is_active' => 1,
        ]);

        $replacement = UploadedFile::fake()->image('wheelchair-new.webp', 800, 600);
        $this->actingAs($superuser)
            ->put(route('admin.facilities.update', $facility), $this->facilityPayload([
                'image' => $replacement,
                'name' => 'Wheelchair Service',
                'sort_order' => 1,
            ]))
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($facility->image_path);
        $this->assertSame('Wheelchair Service', $facility->name);

        $this->actingAs($superuser)
            ->putJson(route('admin.facilities.toggle-active', $facility))
            ->assertOk()
            ->assertJsonPath('is_active', false);

        $this->actingAs($superuser)
            ->deleteJson(route('admin.facilities.destroy', $facility))
            ->assertOk();

        $facility->refresh();
        $this->assertNotNull($facility->deleted_at);
        Storage::disk('public')->assertExists($facility->image_path);

        $this->actingAs($superuser)
            ->postJson(route('admin.recycle-bin.restore'), [
                'type' => 'facilities',
                'ids' => [$facility->id],
            ])
            ->assertOk();
        $this->assertNull($facility->fresh()->deleted_at);

        $facility->delete();
        $imagePath = $facility->image_path;
        $this->actingAs($superuser)
            ->postJson(route('admin.recycle-bin.force-delete'), [
                'type' => 'facilities',
                'ids' => [$facility->id],
            ])
            ->assertOk();

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_facility_validation_enforces_required_image_and_field_limits(): void
    {
        $superuser = $this->userWithRole('superuser');

        $this->actingAs($superuser)
            ->post(route('admin.facilities.store'), [
                'name' => '',
                'caption' => str_repeat('a', 161),
                'description' => str_repeat('b', 2001),
                'location' => str_repeat('c', 256),
                'is_active' => true,
                'sort_order' => -1,
            ])
            ->assertSessionHasErrors(['image', 'name', 'caption', 'description', 'location', 'sort_order']);

        $this->actingAs($superuser)
            ->post(route('admin.facilities.store'), $this->facilityPayload([
                'image' => UploadedFile::fake()->create('large.jpg', 2049, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors('image');
    }

    public function test_gallery_style_listing_includes_facility_information_and_batch_controls(): void
    {
        $superuser = $this->userWithRole('superuser');
        $first = Facility::create($this->record([
            'name' => 'Wheelchair',
            'caption' => 'Mobility support for visitors.',
            'description' => 'Available during mall operating hours.',
            'location' => 'Information Counter',
            'sort_order' => 4,
        ]));
        $second = Facility::create($this->record([
            'name' => 'Baby Stroller',
            'sort_order' => 5,
        ]));

        $this->actingAs($superuser)
            ->get(route('admin.facilities.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonFragment(['recordsTotal' => 2])
            ->assertSee('Mobility support for visitors.', false)
            ->assertSee('Available during mall operating hours.', false)
            ->assertSee('Information Counter', false);

        $this->actingAs($superuser)
            ->postJson(route('admin.facilities.batch-status'), [
                'ids' => [$first->id, $second->id],
                'is_active' => false,
            ])
            ->assertOk();
        $this->assertFalse($first->fresh()->is_active);
        $this->assertFalse($second->fresh()->is_active);

        $this->actingAs($superuser)
            ->putJson(route('admin.facilities.update-sort', $first), ['sort_order' => 2])
            ->assertOk();
        $this->assertSame(2, $first->fresh()->sort_order);

        $this->actingAs($superuser)
            ->postJson(route('admin.facilities.batch-clear-sort'), [
                'ids' => [$first->id, $second->id],
            ])
            ->assertOk();
        $this->assertSame(0, $first->fresh()->sort_order);
        $this->assertSame(0, $second->fresh()->sort_order);
    }

    public function test_datatable_request_returns_facilities_without_relying_on_ajax_header(): void
    {
        $superuser = $this->userWithRole('superuser');
        Facility::create($this->record(['name' => 'Wheelchair']));

        $this->actingAs($superuser)
            ->get(route('admin.facilities.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
            ]))
            ->assertOk()
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('data.0.name', 'Wheelchair');
    }

    public function test_public_page_only_shows_active_facilities_in_display_order(): void
    {
        Facility::create($this->record(['name' => 'Baby Stroller', 'sort_order' => 2]));
        Facility::create($this->record(['name' => 'Wheelchair', 'sort_order' => 1]));
        Facility::create($this->record(['name' => 'Inactive Facility', 'is_active' => false]));
        $deleted = Facility::create($this->record(['name' => 'Deleted Facility']));
        $deleted->delete();

        $this->get(route('frontend.facilities.index'))
            ->assertOk()
            ->assertSeeInOrder(['Wheelchair', 'Baby Stroller'])
            ->assertDontSee('Inactive Facility')
            ->assertDontSee('Deleted Facility')
            ->assertSee('Facilities')
            ->assertSee('gallery-page facilities-page', false)
            ->assertSee('promo-hero-banner', false)
            ->assertSee('gallery-grid facilities-grid', false)
            ->assertSee('--desktop-columns: 4', false)
            ->assertSee('facility-details', false)
            ->assertDontSee('gallery-overlay', false)
            ->assertSee('alt="Wheelchair at Mal Bali Galeria"', false);
    }

    public function test_public_page_has_an_empty_state(): void
    {
        $this->get(route('frontend.facilities.index'))
            ->assertOk()
            ->assertSee('Facility information is being prepared');
    }

    public function test_media_cleanup_preserves_referenced_facility_images_and_finds_orphans(): void
    {
        $superuser = $this->userWithRole('superuser');
        Storage::disk('public')->put('facility_images/used.jpg', 'used');
        Storage::disk('public')->put('facility_images/orphan.jpg', 'orphan');
        Facility::create($this->record(['image_path' => 'facility_images/used.jpg']));

        $this->actingAs($superuser)
            ->get(route('admin.media-cleanup.index'))
            ->assertOk()
            ->assertSee('orphan.jpg')
            ->assertDontSee('used.jpg');
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function facilityPayload(array $overrides = []): array
    {
        return array_merge([
            'image' => UploadedFile::fake()->image('facility.jpg', 720, 480),
            'name' => 'Wheelchair',
            'caption' => 'Available for visitors who need mobility support.',
            'description' => 'Ask our team at the information counter for assistance.',
            'location' => 'Information Counter',
            'is_active' => true,
            'sort_order' => 2,
        ], $overrides);
    }

    private function record(array $overrides = []): array
    {
        return array_merge([
            'image_path' => 'facility_images/facility.jpg',
            'name' => 'Facility',
            'caption' => null,
            'description' => null,
            'location' => null,
            'is_active' => true,
            'sort_order' => 0,
        ], $overrides);
    }
}
