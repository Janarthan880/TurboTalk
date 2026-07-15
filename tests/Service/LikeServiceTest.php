<?php

namespace App\Tests\Service;

use App\Service\LikeService;
use App\Service\LikeStoreInterface;
use PHPUnit\Framework\TestCase;

/**
 * Ces tests ne se connectent à aucun vrai Redis : LikeStoreInterface est
 * remplacée par un faux objet (mock) qui simule ses réponses.
 */
class LikeServiceTest extends TestCase
{
    public function testTogglingALikeForTheFirstTimeAddsTheUser(): void
    {
        $store = $this->createMock(LikeStoreInterface::class);

        $store->method('isMember')->willReturn(false);
        $store->method('countMembers')->willReturn(1);

        $store->expects($this->once())->method('addMember');
        $store->expects($this->never())->method('removeMember');
        $store->expects($this->once())->method('incrementScore')->with(
            'articles:likes:zset',
            '42',
            1
        );

        $service = new LikeService($store);
        $result = $service->toggleLike(42, 7);

        $this->assertTrue($result['liked']);
        $this->assertSame(1, $result['count']);
    }

    public function testTogglingAnExistingLikeRemovesTheUser(): void
    {
        $store = $this->createMock(LikeStoreInterface::class);

        $store->method('isMember')->willReturn(true);
        $store->method('countMembers')->willReturn(0);

        $store->expects($this->once())->method('removeMember');
        $store->expects($this->never())->method('addMember');
        $store->expects($this->once())->method('incrementScore')->with(
            'articles:likes:zset',
            '42',
            -1
        );

        $service = new LikeService($store);
        $result = $service->toggleLike(42, 7);

        $this->assertFalse($result['liked']);
        $this->assertSame(0, $result['count']);
    }

    public function testHasLikedReflectsTheStoreAnswer(): void
    {
        $store = $this->createMock(LikeStoreInterface::class);
        $store->method('isMember')->willReturn(true);

        $service = new LikeService($store);

        $this->assertTrue($service->hasLiked(42, 7));
    }

    public function testCountReturnsTheNumberOfLikers(): void
    {
        $store = $this->createMock(LikeStoreInterface::class);
        $store->method('countMembers')->willReturn(3);

        $service = new LikeService($store);

        $this->assertSame(3, $service->count(42));
    }
}
