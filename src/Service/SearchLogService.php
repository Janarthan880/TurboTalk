<?php

namespace App\Service;

use MongoDB\Driver\Manager;
use MongoDB\Driver\BulkWrite;
use MongoDB\Driver\Command;
use MongoDB\BSON\UTCDateTime;
use stdClass;

class SearchLogService
{
    private Manager $manager;
    private string $dbName;

    public function __construct(string $mongoUrl, string $dbName)
    {
        $this->manager = new Manager($mongoUrl);
        $this->dbName  = $dbName;

        // Création d'index (idempotent)
        $cmd = new Command([
            'createIndexes' => 'search_logs',
            'indexes' => [
                ['key' => ['query' => 1], 'name' => 'query_1'],
                ['key' => ['createdAt' => -1], 'name' => 'createdAt_-1'],
            ],
        ]);
        $this->manager->executeCommand($this->dbName, $cmd);
    }

    public function log(string $query, ?string $userEmail = null): void
    {
        $q = trim($query);
        if ($q === '') return;

        $bulk = new BulkWrite();
        $bulk->insert([
            'query'     => $q,
            'userEmail' => $userEmail,
            'createdAt' => new UTCDateTime((new \DateTimeImmutable())->getTimestamp() * 1000),
        ]);

        $this->manager->executeBulkWrite($this->dbName . '.search_logs', $bulk);
    }

    /** @return array<array{query:string,count:int}> */
    public function topQueries(int $limit = 10): array
    {
        $pipeline = [
            ['$group' => ['_id' => '$query', 'count' => ['$sum' => 1]]],
            ['$sort'  => ['count' => -1]],
            ['$limit' => $limit],
        ];

        $cmd = new Command([
            'aggregate' => 'search_logs',
            'pipeline'  => $pipeline,
            'cursor'    => new stdClass(),
        ]);

        $cursor = $this->manager->executeCommand($this->dbName, $cmd);
        $out = [];
        foreach ($cursor as $doc) {
            $out[] = ['query' => (string)$doc->_id, 'count' => (int)$doc->count];
        }
        return $out;
    }
}
