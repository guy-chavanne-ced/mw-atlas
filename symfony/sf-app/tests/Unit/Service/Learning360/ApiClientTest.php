<?php

namespace App\tests\Unit\Service\Learning360;

use App\Tests\Unit\Service\Learning360\Traits\ApiClientTestHelpers;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @group l360
 */
class ApiClientTest extends TestCase
{
    use ApiClientTestHelpers;

    public function testGetMethodWithoutId(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $client = $this->createApiClient(
            $this->createMockHttpClient(
                $response,
                'GET',
                'https://api.test.com/groups/',
                $this->expectedHeaders()
            )
        );

        $this->assertSame($response, $client->get('groups/', ''));
    }

    public function testGetMethodWithId(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $client = $this->createApiClient(
            $this->createMockHttpClient(
                $response,
                'GET',
                'https://api.test.com/groups/123',
                $this->expectedHeaders()
            )
        );

        $this->assertSame($response, $client->get('groups/', '123'));
    }

    public function testPostMethodWithPayload(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $options = array_merge(
            $this->expectedHeaders(),
            ['json' => ['name' => 'John Doe']]
        );

        $client = $this->createApiClient(
            $this->createMockHttpClient(
                $response,
                'POST',
                'https://api.test.com/groups/',
                $options
            )
        );

        $this->assertSame($response, $client->post('groups/', ['name' => 'John Doe']));
    }

    public function testPutMethodWithPayload(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $options = array_merge(
            $this->expectedHeaders(),
            ['json' => ['status' => 'active']]
        );

        $client = $this->createApiClient(
            $this->createMockHttpClient(
                $response,
                'PUT',
                'https://api.test.com/groups/456',
                $options
            )
        );

        $this->assertSame($response, $client->put('groups/456', ['status' => 'active']));
    }

    public function testDeleteMethod(): void
    {
        $response = $this->createMock(ResponseInterface::class);

        $client = $this->createApiClient(
            $this->createMockHttpClient(
                $response,
                'DELETE',
                'https://api.test.com/groups/789',
                $this->expectedHeaders()
            )
        );

        $this->assertSame($response, $client->delete('groups/789'));
    }
}
