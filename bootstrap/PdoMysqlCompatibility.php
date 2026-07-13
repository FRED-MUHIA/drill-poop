<?php

namespace Pdo;

if (! class_exists(Mysql::class, false)) {
    class Mysql extends \PDO
    {
        public const ATTR_SSL_CA = \PDO::MYSQL_ATTR_SSL_CA;
    }
}
