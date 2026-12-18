<?php

namespace Laravel\Jetstream\Tests;

use Illuminate\Support\Facades\View;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Http\Livewire\TwoFactorAuthenticationForm;
use Laravel\Jetstream\Jetstream;
use Laravel\Jetstream\Tests\Fixtures\User;
use Livewire\Livewire;
use Orchestra\Testbench\Attributes\WithConfig;

#[WithConfig('jetstream.stack', 'livewire')]
class TwoFactorAuthenticationFormTest extends OrchestraTestCase
{
    /** {@inheritdoc} */
    #[\Override]
    protected function defineEnvironment($app)
    {
        $app['config']->set('fortify.features', [
            Features::twoFactorAuthentication([
                'confirm' => true,
                'confirmPassword' => true,
            ]),
        ]);

        Jetstream::useUserModel(User::class);

        View::addLocation(__DIR__.'/../stubs/livewire/resources/views');
    }

    public function test_setup_key_and_recovery_codes_are_hidden_until_password_is_confirmed()
    {
        $user = User::forceCreate([
            'name' => 'Taylor Otwell',
            'email' => 'taylor@laravel.com',
            'password' => 'secret',
            'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
            'two_factor_recovery_codes' => encrypt(json_encode(['first-recovery-code'])),
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($user);

        Livewire::test(TwoFactorAuthenticationForm::class)
            ->set('showingQrCode', true)
            ->set('showingRecoveryCodes', true)
            ->assertDontSee('JBSWY3DPEHPK3PXP')
            ->assertDontSee('first-recovery-code');
    }
}
