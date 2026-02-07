<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\V1\User\Common\ConfigurationController;
use App\Services\User\Common\ConfigurationService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\JsonResponse;

class ConfigurationEndpointTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_configuration_for_valid_request()
    {
        $response = $this->withHeaders([
            'Platform' => 'iOS',
            'Version' => '1.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_OK)
            ->assertJsonStructure([
                "data" => [
                    'force_update' => [
                        'min_version',
                        'has_update',
                    ],
                    'contact_info',
                    'currency',
                    'country_config',
                    'login_options',
                ]
            ]);
    }

    #[Test]
    public function it_returns_error_for_missing_platform_header()
    {
        $response = $this->withHeaders([
            'Version' => '1.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function it_returns_error_for_missing_version_header()
    {
        $response = $this->withHeaders([
            'Platform' => 'iOS',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function it_returns_error_for_invalid_platform()
    {
        $response = $this->withHeaders([
            'Platform' => 'InvalidPlatform',
            'Version' => '1.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
    }

    #[Test]
    public function it_handles_exceptions_gracefully()
    {
        // Simulate an exception in the service layer
        $this->mock(ConfigurationController::class, function ($mock) {
            $mock->shouldReceive('getConfiguration')->andThrow(new \Exception('Service Error'));
        });

        $response = $this->withHeaders([
            'Platform' => 'iOS',
            'Version' => '1.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
    }

    #[Test]
    public function it_returns_correct_force_update_info_for_ios()
    {
        $response = $this->withHeaders([
            'Platform' => 'iOS',
            'Version' => '0.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_OK)
            ->assertJson([
                "data"  => [
                    'force_update' => [
                        'min_version' => '1.0.0',
                        'has_update' => true,
                    ],
                ]
            ]);
    }

    #[Test]
    public function it_returns_correct_force_update_info_for_android()
    {
        $response = $this->withHeaders([
            'Platform' => 'ANDROID',
            'Version' => '0.0.0',
            'X-Api-Key' => env("X_API_KEY")
        ])->getJson('/api/v1/configurations');

        $response->assertStatus(JsonResponse::HTTP_OK)
            ->assertJson([
                "data"  => [
                    'force_update' => [
                        'min_version' => '1.0.0',
                        'has_update' => true,
                    ],
                ]
            ]);
    }
}
