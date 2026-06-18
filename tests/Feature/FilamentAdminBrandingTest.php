<?php

namespace Tests\Feature;

use App\Filament\Resources\DjProfileResource;
use App\Models\DjProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminBrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_shows_brand_logo_and_favicon(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('images/admin-logo.svg', false);
        $response->assertSee('favicon.svg', false);
    }

    public function test_profile_slug_field_is_disabled_and_not_dehydrated(): void
    {
        $profile = DjProfile::factory()->create([
            'slug' => 'avicii',
            'is_published' => true,
        ]);

        $user = User::factory()->create();

        $component = Livewire::actingAs($user)
            ->test(DjProfileResource\Pages\EditDjProfile::class, ['record' => $profile->getRouteKey()]);

        $slugField = collect($component->instance()->form->getFlatFields())->first(fn ($field) => $field->getName() === 'slug');

        $this->assertNotNull($slugField);
        $this->assertTrue($slugField->isDisabled());
        $this->assertFalse($slugField->isDehydrated());

        $profile->update(['name' => 'AVICII Updated']);

        $profile->refresh();
        $this->assertSame('avicii', $profile->slug);
    }
}
