<?php

namespace Checkin\Tests\Feature;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Checkin\Tests\Fixtures\AdminPanelProvider;
use Checkin\Tests\TestCase;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Livewire\LivewireServiceProvider;

class FilamentTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ...parent::getPackageProviders($app),
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            SchemasServiceProvider::class,
            FormsServiceProvider::class,
            ActionsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            FilamentServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    public function test_the_login_page_of_the_panel_has_the_button(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Enter with Checkin')
            ->assertSee('https://app.test/auth/checkin/redirect?panel=admin');
    }

    public function test_the_button_disappears_when_the_package_is_disabled(): void
    {
        config()->set('checkin.enabled', false);

        $this->get('/admin/login')->assertOk()->assertDontSee('Enter with Checkin');
    }

    public function test_the_person_returns_to_the_panel(): void
    {
        $this->fakeServer();
        $this->get('/auth/checkin/redirect?panel=admin')->assertSessionHas('checkin.panel', 'admin');

        $pending = $this->pendingSignIn();

        $this->get('/auth/checkin/callback?code=the-code&state='.$pending['state'])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_an_error_is_shown_on_the_login_page_of_the_panel(): void
    {
        $this->fakeServer();
        $this->get('/auth/checkin/redirect?panel=admin');

        $this->followingRedirects()
            ->get('/auth/checkin/callback?error=access_denied&error_description=Not+for+you')
            ->assertOk()
            ->assertSee('data-checkin-error', false)
            ->assertSee('Not for you');
    }

    public function test_an_unknown_panel_changes_nothing(): void
    {
        $this->fakeServer();
        $this->get('/auth/checkin/redirect?panel=nowhere');

        $pending = $this->pendingSignIn();

        $this->get('/auth/checkin/callback?code=the-code&state='.$pending['state'])->assertRedirect('/');
    }
}
