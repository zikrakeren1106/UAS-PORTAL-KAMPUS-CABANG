<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_diakses_tamu(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Masuk ke Panel Admin');
        $response->assertSee('Portal Kampus Cabang');
        $response->assertSee('method="POST"', false);
        $response->assertSee('action="'.route('login.store').'"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('autocomplete="username"', false);
        $response->assertSee('autocomplete="current-password"', false);
        $response->assertSee('aria-label="Tampilkan password"', false);
        $this->assertGuest();
    }

    /**
     * @return array<string, array{0: UserRole}>
     */
    public static function roleProvider(): array
    {
        return [
            'admin' => [UserRole::Admin],
            'editor' => [UserRole::Editor],
        ];
    }

    #[DataProvider('roleProvider')]
    public function test_pengguna_terautentikasi_diarahkan_dari_halaman_login(UserRole $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this
            ->actingAs($user)
            ->get(route('login'))
            ->assertRedirect('/admin');
    }

    #[DataProvider('roleProvider')]
    public function test_admin_dan_editor_dapat_login_dengan_kredensial_valid(UserRole $role): void
    {
        $user = User::factory()->create([
            'email' => 'pengguna.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
            'role' => $role,
        ]);

        $halamanLogin = $this->get(route('login'))->assertOk();
        $sessionIdSebelumLogin = $this->sessionIdDariRespons($halamanLogin);

        $response = $this
            ->withCookie(config('session.cookie'), $sessionIdSebelumLogin)
            ->post(route('login.store'), [
                'email' => '  PENGGUNA.UJI@KAMPUSCABANG.AC.ID  ',
                'password' => 'Rahasia-Uji-123!',
            ]);

        $response->assertRedirect('/admin');
        $response->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame(
            $sessionIdSebelumLogin,
            $this->sessionIdDariRespons($response),
            'Session ID harus diregenerasi setelah login berhasil.'
        );
    }

    public function test_login_mengarahkan_pengguna_ke_url_yang_dituju_sebelumnya(): void
    {
        $user = User::factory()->create([
            'email' => 'tujuan.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);
        $tujuan = url('/admin/berita');

        $response = $this
            ->withSession(['url.intended' => $tujuan])
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'Rahasia-Uji-123!',
            ]);

        $response->assertRedirect($tujuan);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_password_salah_tidak_mengautentikasi_pengguna(): void
    {
        $user = User::factory()->create([
            'email' => 'gagal.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);

        $response = $this
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'Password-Salah-456!',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ]);
        $response->assertSessionHasInput('email', $user->email);
        $this->assertArrayNotHasKey('password', session()->getOldInput());
        $this->assertGuest();
    }

    public function test_login_gagal_dengan_email_tidak_terdaftar_memberi_pesan_yang_sama(): void
    {
        User::factory()->create([
            'email' => 'terdaftar.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);

        $response = $this
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'tidak.terdaftar@kampuscabang.ac.id',
                'password' => 'Rahasia-Uji-123!',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ]);
        $response->assertSessionHasInput('email', 'tidak.terdaftar@kampuscabang.ac.id');
        $this->assertGuest();
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string, 2: string}>
     */
    public static function kredensialTidakValidProvider(): array
    {
        return [
            'email kosong' => [
                ['email' => '', 'password' => 'Rahasia-Uji-123!'],
                'email',
                'Email wajib diisi.',
            ],
            'email bukan format email' => [
                ['email' => 'bukan-email', 'password' => 'Rahasia-Uji-123!'],
                'email',
                'Format email tidak valid.',
            ],
            'email lebih dari 150 karakter' => [
                ['email' => str_repeat('a', 140).'@example.com', 'password' => 'Rahasia-Uji-123!'],
                'email',
                'Email maksimal 150 karakter.',
            ],
            'password kosong' => [
                ['email' => 'valid@kampuscabang.ac.id', 'password' => ''],
                'password',
                'Password wajib diisi.',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $kredensial
     */
    #[DataProvider('kredensialTidakValidProvider')]
    public function test_login_menolak_input_tidak_valid_dengan_pesan_berbahasa_indonesia(
        array $kredensial,
        string $field,
        string $pesan
    ): void {
        $response = $this
            ->from(route('login'))
            ->post(route('login.store'), $kredensial);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([$field => $pesan]);
        $this->assertGuest();
    }

    public function test_input_email_berupa_array_ditolak_validasi_tanpa_error_server(): void
    {
        $response = $this
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => ['admin@kampuscabang.ac.id'],
                'password' => 'Rahasia-Uji-123!',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan_gagal_dan_dapat_dicoba_lagi_setelah_jeda(): void
    {
        $user = User::factory()->create([
            'email' => 'batas.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);

        for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
            // Variasi kapitalisasi email tetap dihitung sebagai kunci yang sama.
            $email = $percobaan % 2 === 0 ? strtoupper($user->email) : $user->email;

            $response = $this
                ->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $email,
                    'password' => 'Password-Salah-'.$percobaan,
                ]);

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors('email');
            $this->assertGuest();
        }

        $terkunci = $this
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'Rahasia-Uji-123!',
            ]);

        $terkunci->assertRedirect(route('login'));
        $terkunci->assertSessionHasErrors('email');

        $pesanKunci = session('errors')->first('email');
        $this->assertIsString($pesanKunci);
        $this->assertStringContainsString('Terlalu banyak percobaan login', $pesanKunci);
        $this->assertGuest();

        $this->travel(61)->seconds();

        $setelahJeda = $this
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'Rahasia-Uji-123!',
            ]);

        $setelahJeda->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_rate_limit_login_dipisahkan_berdasarkan_alamat_ip(): void
    {
        $user = User::factory()->create([
            'email' => 'ip.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);

        for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
            $this
                ->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $user->email,
                    'password' => 'Password-Salah-'.$percobaan,
                ])
                ->assertSessionHasErrors('email');
        }

        // Email yang sama dari alamat IP berbeda memiliki kunci rate limit sendiri.
        $response = $this
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'Rahasia-Uji-123!',
            ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengguna_dapat_logout_dan_session_diinvalidate(): void
    {
        $user = User::factory()->create([
            'email' => 'logout.uji@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
        ]);

        $login = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Rahasia-Uji-123!',
        ]);
        $login->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $sessionIdSetelahLogin = $this->sessionIdDariRespons($login);

        $this
            ->withCookie(config('session.cookie'), $sessionIdSetelahLogin)
            ->withSession(['penanda_sesi' => 'data-lama']);
        $tokenSebelumLogout = session()->token();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah keluar dari panel admin.');
        $this->assertGuest();
        $this->assertNull(session('penanda_sesi'));
        $this->assertNotSame($tokenSebelumLogout, session()->token());
        $this->assertNotSame(
            $sessionIdSetelahLogin,
            $this->sessionIdDariRespons($response),
            'Session ID harus diganti setelah logout.'
        );
    }

    public function test_tamu_tidak_dapat_mengakses_proses_logout(): void
    {
        $this
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * Mengambil nilai session ID dari cookie sesi terenkripsi pada respons.
     */
    private function sessionIdDariRespons(TestResponse $response): string
    {
        $cookie = $response->getCookie(config('session.cookie'));

        $this->assertNotNull($cookie, 'Cookie sesi tidak ditemukan pada respons.');

        return $cookie->getValue();
    }
}
