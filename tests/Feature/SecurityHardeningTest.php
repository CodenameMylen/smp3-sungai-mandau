<?php

namespace Tests\Feature;

use App\Models\Jurusan;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_security_headers_are_applied_to_public_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
        $response->assertHeader('X-XSS-Protection', '0');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $response->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');
        $this->assertNotEmpty($response->headers->get('Permissions-Policy'));
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("object-src 'none'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_sensitive_routes_disable_browser_caching(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
    }

    public function test_payment_webhook_fails_closed_without_valid_signature(): void
    {
        config(['payment.webhook_secret' => 'test-webhook-secret-123']);

        $this->postJson('/webhook/payment/unknown', ['event' => 'paid'])
            ->assertStatus(404);

        $this->postJson('/webhook/payment/xendit', ['event' => 'paid'])
            ->assertStatus(401);

        $this->postJson('/webhook/payment/xendit', ['event' => 'paid'], [
            'X-Webhook-Signature' => 'invalid-signature',
        ])->assertStatus(401);

        $payload = json_encode(['event' => 'paid', 'amount' => 50000]);
        $validSignature = hash_hmac('sha256', (string) $payload, 'test-webhook-secret-123');

        $this->call(
            'POST',
            '/webhook/payment/xendit',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_WEBHOOK_SIGNATURE' => $validSignature,
            ],
            (string) $payload
        )->assertStatus(200);
    }

    public function test_payment_webhook_rejects_when_secret_missing(): void
    {
        config(['payment.webhook_secret' => '']);

        $this->postJson('/webhook/payment/xendit', ['event' => 'paid'])
            ->assertStatus(503);
    }

    public function test_api_prevents_student_from_accessing_another_students_data(): void
    {
        $siswaRole = Role::create(['nama' => 'Siswa', 'slug' => 'siswa']);
        $jurusan = Jurusan::create([
            'kode' => 'UMM',
            'nama' => 'Umum',
            'slug' => 'umum',
            'kuota_ppdb' => 100,
        ]);
        $classA = SchoolClass::create([
            'jurusan_id' => $jurusan->id,
            'nama' => 'VII-A',
            'tingkat' => 7,
            'semester' => 1,
            'tahun_ajaran' => '2025/2026',
        ]);
        $classB = SchoolClass::create([
            'jurusan_id' => $jurusan->id,
            'nama' => 'VII-B',
            'tingkat' => 7,
            'semester' => 1,
            'tahun_ajaran' => '2025/2026',
        ]);

        $userA = User::factory()->create(['role_id' => $siswaRole->id, 'nomor_induk' => 'SIS001']);
        $userB = User::factory()->create(['role_id' => $siswaRole->id, 'nomor_induk' => 'SIS002']);

        $studentA = Student::create([
            'user_id' => $userA->id,
            'jurusan_id' => $jurusan->id,
            'school_class_id' => $classA->id,
            'nis' => '1001',
            'tempat_lahir' => 'Siak',
            'tanggal_lahir' => '2012-05-10',
            'no_hp_orang_tua' => '081234567890',
        ]);
        $studentB = Student::create([
            'user_id' => $userB->id,
            'jurusan_id' => $jurusan->id,
            'school_class_id' => $classB->id,
            'nis' => '1002',
            'tempat_lahir' => 'Siak',
            'tanggal_lahir' => '2012-06-15',
            'no_hp_orang_tua' => '081234567891',
        ]);

        Sanctum::actingAs($userA);

        $this->getJson("/api/v1/siswa/{$studentA->id}/jadwal")->assertStatus(200);
        $this->getJson("/api/v1/siswa/{$studentA->id}/tagihan")->assertStatus(200);
        $this->getJson("/api/v1/kelas/{$classA->id}/siswa")->assertStatus(200);

        $this->getJson("/api/v1/siswa/{$studentB->id}/jadwal")->assertStatus(403);
        $this->getJson("/api/v1/siswa/{$studentB->id}/nilai")->assertStatus(403);
        $this->getJson("/api/v1/siswa/{$studentB->id}/tagihan")->assertStatus(403);
        $this->getJson("/api/v1/kelas/{$classB->id}/siswa")->assertStatus(403);
    }

    public function test_registration_enforces_strong_password_policy(): void
    {
        Role::create(['nama' => 'Pendaftar', 'slug' => 'pendaftar']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'weakpass@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertSessionHasErrors('password');
    }
}
