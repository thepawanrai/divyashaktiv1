<?php
declare(strict_types=1);

/**
 * PDO MySQL Database Connection Singleton
 */

require_once dirname(__DIR__) . '/config.php';

function gow_db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (DB_USER === '' || DB_NAME === '') {
        throw new RuntimeException('Database configuration is incomplete. Configure DB_NAME, DB_USER, and DB_PASS in config.local.php.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}
