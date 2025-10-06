<?php

namespace App\tests\Unit\Factory\Learning360;

use App\Factory\Learning360\GroupFactory;
use App\Interface\Learning360\SynchronizableGroupInterface;
use App\Service\Learning360\ApiClient;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * @group l360
 */
class GroupFactoryTest extends TestCase
{
    public function testCreateMethodReturnsId(): void
    {
        $mockObject = $this->createMock(SynchronizableGroupInterface::class);
        $mockObject->method('getGroupName')->willReturn('Test Group');
        $mockObject->method('getGroupParentId')->willReturn('parent123');
        $mockObject->method('getCustomIdentifier')->willReturn('custom identifier');

        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockResponse->method('getContent')->willReturn(json_encode(['id' => 'group123']));

        $apiClient = $this->createMock(ApiClient::class);
        $apiClient->method('post')
                   ->willReturn($mockResponse);

        $factory = new GroupFactory($apiClient);
        $id = $factory->create($mockObject);

        $this->assertSame('group123', $id);
    }

    public function testUpdateMethodCallsCorrectEndpoint(): void
    {
        $learning360Obj = $this->createMock(SynchronizableGroupInterface::class);
        $learning360Obj->method('getGroupName')->willReturn('Updated Group');
        $learning360Obj->method('getGroupParentId')->willReturn('parent456');
        $learning360Obj->method('getLearning360Id')->willReturn('uid123');

        $mockClient = $this->createMock(ApiClient::class);
        $mockClient->expects($this->once())
                   ->method('put')
                   ->with('groups/uid123', [
                       'name' => 'Updated Group',
                       'public' => 'false',
                       'parent' => 'parent456',
                   ]);

        $factory = new GroupFactory($mockClient);
        $factory->update($learning360Obj);
    }
}
