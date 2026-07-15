<?php

namespace App\Service;

use Predis\ClientInterface;

/**
 * Seule classe du projet qui parle réellement à Predis. LikeService, lui,
 * ne connaît que LikeStoreInterface — donc en test, on peut remplacer cet
 * adaptateur par un simple mock sans jamais toucher à un vrai Redis.
 */
class PredisLikeStore implements LikeStoreInterface
{
    public function __construct(private ClientInterface $redis)
    {
    }

    public function isMember(string $key, string $member): bool
    {
        return (bool) $this->redis->sismember($key, $member);
    }

    public function addMember(string $key, string $member): void
    {
        $this->redis->sadd($key, [$member]);
    }

    public function removeMember(string $key, string $member): void
    {
        $this->redis->srem($key, [$member]);
    }

    public function incrementScore(string $set, string $member, int $by): void
    {
        $this->redis->zincrby($set, $by, $member);
    }

    public function countMembers(string $key): int
    {
        return (int) $this->redis->scard($key);
    }
}
