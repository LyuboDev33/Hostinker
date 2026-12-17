<?php

namespace App\Services\Dashboard;

use App\Models\Admin\VPS;
use App\Models\UserHosting;
use App\Services\Admin\SSHService;
use RuntimeException;

class DatabaseService
{
    public function __construct(
        private readonly SSHService $sshService
    ) {}

    /**
     * Create a database and its dedicated MySQL user.
     *
     * Returns a boolean because we verify that both the database
     * and its dedicated user actually exist on the MySQL server
     * before confirming that the operation was successful.
     *
     * @return bool
     */
    public function createDatabase(
        UserHosting $userHosting,
        string $databaseName,
        string $username,
        string $password
    ): bool {


        $password = str_replace("'", "''", $password);

        $sql = "
    SET SESSION sql_mode = 'NO_BACKSLASH_ESCAPES';

    CREATE DATABASE `{$databaseName}`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

    CREATE USER '{$username}'@'localhost'
    IDENTIFIED BY '{$password}';

    GRANT CREATE, ALTER, CREATE VIEW, INDEX, SELECT, DELETE,
    INSERT, SHOW VIEW, ALTER ROUTINE, CREATE ROUTINE,
    DROP, LOCK TABLES, TRIGGER, CREATE TEMPORARY TABLES,
    EXECUTE, REFERENCES, UPDATE, EVENT
    ON `{$databaseName}`.*
    TO '{$username}'@'localhost';

    FLUSH PRIVILEGES;
";

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- mysql -u root -e ' . escapeshellarg($sql);

        $this->sshService->persistentSSH($userHosting->vps, $command);

        // Verify that both the database and its dedicated user exist.
        $verificationSql = "
        SELECT IF(
            EXISTS(
                SELECT 1 FROM information_schema.SCHEMATA
                WHERE SCHEMA_NAME = '{$databaseName}'
            )
            AND EXISTS(
                SELECT 1 FROM mysql.user
                WHERE User = '{$username}' AND Host = 'localhost'
            ),
            1, 0
        );
    ";

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- mysql -u root --batch --skip-column-names -e ' . escapeshellarg($verificationSql);

        $result = $this->sshService->persistentSSH($userHosting->vps, $command);

        return trim($result) === '1';
    }

    /**
     * Update the MySQL user's password.
     */
    public function updateDatabase(
        UserHosting $userHosting,
        string $username,
        string $password
    ): void {
        if (!preg_match('/\A[a-zA-Z0-9_]{1,32}\z/', $username)) {
            throw new RuntimeException('Invalid database username.');
        }

        $password = str_replace("'", "''", $password);

        $sql = "
            SET SESSION sql_mode = 'NO_BACKSLASH_ESCAPES';

            ALTER USER '{$username}'@'localhost'
            IDENTIFIED BY '{$password}';
        ";

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- mysql -u root -e ' . escapeshellarg($sql);

        $this->sshService->persistentSSH($userHosting->vps, $command);
    }

    /**
     * Delete a database and its MySQL user.
     *
     * Returns a boolean because we verify that both the database
     * and its dedicated user no longer exist on the MySQL server
     * before confirming that the operation was successful.
     *
     * @return bool
     */
    public function deleteDatabase(
        UserHosting $userHosting,
        string $databaseName,
        string $username
    ): bool {


        $sql = "
        DROP DATABASE IF EXISTS `{$databaseName}`;

        DROP USER IF EXISTS '{$username}'@'localhost';
    ";

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- mysql -u root -e ' . escapeshellarg($sql);

        $this->sshService->persistentSSH($userHosting->vps, $command);

        // Verify that both the database and its MySQL user no longer exist.
        $verificationSql = "
        SELECT IF(
            NOT EXISTS(
                SELECT 1 FROM information_schema.SCHEMATA
                WHERE SCHEMA_NAME = '{$databaseName}'
            )
            AND NOT EXISTS(
                SELECT 1 FROM mysql.user
                WHERE User = '{$username}' AND Host = 'localhost'
            ),
            1, 0
        );
    ";

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- mysql -u root --batch --skip-column-names -e ' . escapeshellarg($verificationSql);

        $result = $this->sshService->persistentSSH($userHosting->vps, $command);

        return trim($result) === '1';
    }

   
}
