<?php

namespace App\Service;

/**
 * Abstraction volontairement réduite à ce dont LikeService a besoin.
 * Plus simple et plus fiable à mocker dans les tests que l'interface complète
 * de Predis (qui contient beaucoup de méthodes internes non liées aux likes).
 */
interface LikeStoreInterface
{
    public function isMember(string $key, string $member): bool;

    public function addMember(string $key, string $member): void;

    public function removeMember(string $key, string $member): void;

    public function incrementScore(string $set, string $member, int $by): void;

    public function countMembers(string $key): int;
}
