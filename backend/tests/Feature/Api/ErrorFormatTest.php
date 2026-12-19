<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use RuntimeException;
use Tests\TestCase;

class ErrorFormatTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_errors_are_in_arabic(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'حقل البريد الإلكتروني مطلوب.')
            ->assertJsonPath('errors.password.0', 'حقل كلمة المرور مطلوب.')
            ->assertJsonPath('message', 'حقل البريد الإلكتروني مطلوب. (وخطأ آخر)');
    }

    public function test_wrong_login_says_so_in_arabic(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'بيانات الدخول غير صحيحة.');
    }

    public function test_unauthenticated(): void
    {
        $this->getJson('/api/v1/employees')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'يجب تسجيل الدخول أولاً.']);
    }

    public function test_missing_record(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/employees/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'العنصر المطلوب غير موجود.']);
    }

    public function test_unknown_route(): void
    {
        $this->getJson('/api/v1/no-such-route')
            ->assertNotFound()
            ->assertExactJson(['message' => 'العنصر المطلوب غير موجود.']);
    }

    public function test_forbidden(): void
    {
        Route::get('api/v1/test-forbidden', fn () => throw new AuthorizationException);

        $this->getJson('/api/v1/test-forbidden')
            ->assertForbidden()
            ->assertExactJson(['message' => 'ليس لديك صلاحية للقيام بهذا الإجراء.']);
    }

    public function test_server_errors_hide_the_details_in_production(): void
    {
        config(['app.debug' => false]);
        Route::get('api/v1/test-crash', fn () => throw new RuntimeException('secret detail'));

        $this->getJson('/api/v1/test-crash')
            ->assertStatus(500)
            ->assertExactJson(['message' => 'حدث خطأ في الخادم، حاول مرة أخرى لاحقاً.']);
    }

    public function test_too_many_login_attempts_keep_the_retry_header(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/v1/auth/login', []);
        }

        $this->postJson('/api/v1/auth/login', [])
            ->assertTooManyRequests()
            ->assertHeader('Retry-After')
            ->assertExactJson(['message' => 'محاولات كثيرة، انتظر قليلاً ثم حاول مرة أخرى.']);
    }
}
