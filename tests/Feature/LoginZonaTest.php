<?php

namespace Tests\Feature;

use App\Support\Totp;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginZonaTest extends TestCase
{
    private string $secreto = 'JBSWY3DPEHPK3PXP';

    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'array', 'cache.default' => 'array']);
        putenv('LOGIN_USER=admin');
        putenv('LOGIN_PASS_HASH='.Hash::make('secreta'));
        $_ENV['LOGIN_USER'] = 'admin';
        $_ENV['LOGIN_PASS_HASH'] = getenv('LOGIN_PASS_HASH');
        config(['zona.nombre' => 'Europa', 'zona.totp_secreto' => $this->secreto]);
    }

    public function test_el_login_muestra_la_zona_y_el_pais(): void
    {
        $this->get('/login', ['CF-IPCountry' => 'ES'])
            ->assertOk()
            ->assertSee('Zona: <b>Europa</b>', false)
            ->assertSee('entrando desde ES');
    }

    public function test_totp_coincide_con_el_vector_del_rfc(): void
    {
        // RFC 6238, secreto ASCII "12345678901234567890", T=59 → 94287082 (8 dígitos) → 287082
        $this->assertSame('287082', Totp::codigo('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', 59));
    }

    public function test_flujo_completo_con_mfa_muestra_la_zona_despues_del_login(): void
    {
        $this->post('/login', ['usuario' => 'admin', 'password' => 'secreta'])->assertRedirect('/mfa');
        $this->get('/')->assertRedirect('/login');
        $this->get('/mfa')->assertOk()->assertSee('Zona: <b>Europa</b>', false);

        $this->post('/mfa', ['codigo' => '000000'])->assertSessionHas('error');

        $this->post('/mfa', ['codigo' => Totp::codigo($this->secreto)])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Zona: <b>Europa</b>', false);
    }

    public function test_contrasena_incorrecta_no_llega_al_mfa(): void
    {
        $this->post('/login', ['usuario' => 'admin', 'password' => 'mala'])->assertSessionHas('error');
        $this->get('/mfa')->assertRedirect('/login');
    }

    public function test_bloquea_despues_de_5_codigos_malos(): void
    {
        $this->post('/login', ['usuario' => 'admin', 'password' => 'secreta']);
        for ($i = 0; $i < 4; $i++) {
            $this->post('/mfa', ['codigo' => '000000'])->assertSessionHas('error');
        }
        $this->post('/mfa', ['codigo' => '000000'])->assertRedirect('/login');
        $this->post('/mfa', ['codigo' => Totp::codigo($this->secreto)])->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }
}
