<?php

namespace App\Service;

class LikeService
{
    public function __construct(private LikeStoreInterface $store)
    {
    }

    private function likersKey(int $articleId): string
    {
        return "article:{$articleId}:likers";
    }

    /**
     * Toggle (like/unlike) pour un user sur un article.
     * @return array{liked:bool,count:int}
     */
    public function toggleLike(int $articleId, int $userId): array
    {
        $key = $this->likersKey($articleId);

        if ($this->store->isMember($key, (string) $userId)) {
            // UNLIKE
            $this->store->removeMember($key, (string) $userId);
            $this->store->incrementScore('articles:likes:zset', (string) $articleId, -1);
            return ['liked' => false, 'count' => $this->count($articleId)];
        }

        // LIKE
        $this->store->addMember($key, (string) $userId);
        $this->store->incrementScore('articles:likes:zset', (string) $articleId, 1);
        return ['liked' => true, 'count' => $this->count($articleId)];
    }

    public function hasLiked(int $articleId, int $userId): bool
    {
        return $this->store->isMember($this->likersKey($articleId), (string) $userId);
    }

    public function count(int $articleId): int
    {
        return $this->store->countMembers($this->likersKey($articleId));
    }
}
