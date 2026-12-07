<?php

namespace Utils;

use PDO;
use MongoDB\Client;
use MongoDB\Collection;

class Utils {
    public static function connect(): PDO {
        return new PDO(
            'mysql:host=' . \DB_HOST . ';dbname=' . \DB_NAME, \DB_USERNAME, \DB_PASSWORD,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]
        );
    }

    public static function sanitize(string $str):string {
    return 
        htmlspecialchars(strip_tags(trim($str)), ENT_COMPAT);
    }

    public static function connectNoSQL(string $dbName = 'lab_files', string $collectionName = 'files'): Collection {
        $uri = 'mongodb://127.0.0.1:27017';
        $client = new Client($uri);

        return $client->selectCollection($dbName, $collectionName);
    }
}