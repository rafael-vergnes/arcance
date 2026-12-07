<?php

namespace Model;

use MongoDB\Collection;

class ModelFileNoSQL {
    
    private Collection $collection;

    public function __construct(Collection $collection){
        $this->collection = $collection;
    }

    public function findAllNoSQL(): array {
        $cursor = $this->collection->find();
        $files = [];

        foreach ($cursor as $doc) {
            $files[] = [
                'id' => (string) $doc['_id'],
                'name' => (string) $doc['name'],
                'url' => (string) $doc['url'],
            ];
        }
        return $files;
    }
}