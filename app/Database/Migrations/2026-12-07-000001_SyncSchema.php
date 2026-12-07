<?php

namespace App\Database\Migrations;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Migration;

/**
 * Baseline schema for the events application.
 *
 * The production database was built by hand before migrations existed, so
 * this migration is written to be safe to run against a database that already
 * holds live data:
 *
 *   - a table that does not exist is created in full (columns, keys, FKs);
 *   - a table that already exists is left alone, except that any column the
 *     application needs but the table lacks is ADDED.
 *
 * Nothing is ever dropped, renamed or altered, and down() is a no-op, so a
 * rollback cannot destroy production data.
 *
 * Tables are listed in dependency order (FK parents first).
 */
class SyncSchema extends Migration
{
    private const TABLE_OPTIONS = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci';

    /**
     * table => [
     *   'columns' => [name => SQL column definition],
     *   'keys'    => [SQL key / constraint lines, used only when creating],
     * ]
     */
    private function schema(): array
    {
        return [
            'users' => [
                'columns' => [
                    'id'                 => 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'uuid'               => 'CHAR(36) DEFAULT NULL',
                    'first_name'         => 'VARCHAR(100) NOT NULL',
                    'last_name'          => 'VARCHAR(100) NOT NULL',
                    'email'              => 'VARCHAR(150) NOT NULL',
                    'password'           => 'VARCHAR(255) NOT NULL',
                    'role'               => "ENUM('user','admin') DEFAULT 'user'",
                    'is_active'          => 'TINYINT(1) DEFAULT 1',
                    'reset_token'        => 'VARCHAR(255) DEFAULT NULL',
                    'reset_token_expiry' => 'DATETIME DEFAULT NULL',
                    'email_verified_at'  => 'DATETIME DEFAULT NULL',
                    'remember_token'     => 'VARCHAR(255) DEFAULT NULL',
                    'last_login'         => 'DATETIME DEFAULT NULL',
                    'created_at'         => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at'         => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'UNIQUE KEY `email` (`email`)',
                    'UNIQUE KEY `uuid` (`uuid`)',
                ],
            ],

            'events' => [
                'columns' => [
                    'id'                  => 'BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'uuid'                => 'CHAR(36) DEFAULT NULL',
                    'title'               => 'VARCHAR(255) NOT NULL',
                    'slug'                => 'VARCHAR(255) DEFAULT NULL',
                    'description'         => 'TEXT DEFAULT NULL',
                    'location'            => 'VARCHAR(255) DEFAULT NULL',
                    'venue'               => 'VARCHAR(255) DEFAULT NULL',
                    'event_date'          => 'DATETIME NOT NULL',
                    'end_date'            => 'DATETIME DEFAULT NULL',
                    'abstract_deadline'   => 'DATE DEFAULT NULL',
                    'status'              => "ENUM('draft','published','cancelled','completed') DEFAULT 'draft'",
                    'currency'            => "VARCHAR(10) NOT NULL DEFAULT 'KES'",
                    'banner'              => 'VARCHAR(255) DEFAULT NULL',
                    'flyer'               => 'VARCHAR(255) DEFAULT NULL',
                    'created_by'          => 'BIGINT(20) UNSIGNED DEFAULT NULL',
                    'is_active'           => 'TINYINT(1) DEFAULT 1',
                    'created_at'          => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at'          => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
                    'abstract_start_date' => 'DATE DEFAULT NULL',
                    'abstract_end_date'   => 'DATE DEFAULT NULL',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'UNIQUE KEY `uuid` (`uuid`)',
                    'UNIQUE KEY `slug` (`slug`)',
                    'KEY `event_date` (`event_date`)',
                    'KEY `status` (`status`)',
                    'KEY `created_by` (`created_by`)',
                ],
            ],

            'event_ticket_types' => [
                'columns' => [
                    'id'         => 'INT(11) NOT NULL AUTO_INCREMENT',
                    'uuid'       => 'CHAR(36) DEFAULT NULL',
                    'event_id'   => 'INT(11) NOT NULL',
                    'name'       => 'VARCHAR(100) DEFAULT NULL',
                    'price'      => 'DECIMAL(10,2) NOT NULL',
                    'sale_price' => 'DECIMAL(10,2) DEFAULT NULL',
                    'quantity'   => 'INT(11) NOT NULL',
                    'sold'       => 'INT(11) DEFAULT 0',
                    'sale_start' => 'DATETIME DEFAULT NULL',
                    'sale_end'   => 'DATETIME DEFAULT NULL',
                    'is_active'  => 'TINYINT(1) DEFAULT 1',
                    'created_at' => 'DATETIME DEFAULT NULL',
                    'updated_at' => 'DATETIME DEFAULT NULL',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'UNIQUE KEY `uuid` (`uuid`)',
                ],
            ],

            'event_topics' => [
                'columns' => [
                    'id'          => 'INT(11) NOT NULL AUTO_INCREMENT',
                    'event_id'    => 'INT(11) DEFAULT NULL',
                    'title'       => 'VARCHAR(150) DEFAULT NULL',
                    'description' => 'TEXT DEFAULT NULL',
                    'is_active'   => 'TINYINT(1) DEFAULT 1',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                ],
            ],

            'event_terms' => [
                'columns' => [
                    'id'         => 'BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'event_id'   => 'BIGINT(20) UNSIGNED NOT NULL',
                    'content'    => 'LONGTEXT NOT NULL',
                    'created_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'UNIQUE KEY `unique_event_terms` (`event_id`)',
                    'CONSTRAINT `fk_event_terms_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
                ],
            ],

            'event_memberships' => [
                'columns' => [
                    'id'                    => 'INT(11) NOT NULL AUTO_INCREMENT',
                    'user_id'               => 'INT(11) DEFAULT NULL',
                    'event_id'              => 'INT(11) NOT NULL',
                    'ticket_type_id'        => 'INT(11) NOT NULL',
                    'topic_id'              => 'INT(11) DEFAULT NULL',
                    'quantity'              => 'INT(11) NOT NULL DEFAULT 1',
                    'amount'                => 'DECIMAL(10,2) NOT NULL DEFAULT 0.00',
                    'total'                 => 'DECIMAL(10,2) NOT NULL DEFAULT 0.00',
                    'terms_accepted'        => 'TINYINT(1) NOT NULL DEFAULT 0',
                    'terms_accepted_at'     => 'DATETIME DEFAULT NULL',
                    'country'               => 'VARCHAR(100) DEFAULT NULL',
                    'city'                  => 'VARCHAR(150) DEFAULT NULL',
                    'occupation'            => 'VARCHAR(150) DEFAULT NULL',
                    'institution'           => 'VARCHAR(150) DEFAULT NULL',
                    'status'                => "ENUM('pending','paid','rejected','cancelled') DEFAULT 'pending'",
                    'payment_ref'           => 'VARCHAR(100) DEFAULT NULL',
                    'payment_method'        => 'VARCHAR(50) DEFAULT NULL',
                    'invoice_number'        => 'VARCHAR(50) DEFAULT NULL',
                    'invoice_downloaded'    => 'TINYINT(1) DEFAULT 0',
                    'invoice_downloaded_at' => 'DATETIME DEFAULT NULL',
                    'created_at'            => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at'            => 'DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                ],
            ],

            'event_abstracts' => [
                'columns' => [
                    'id'             => 'BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'uuid'           => 'CHAR(36) DEFAULT NULL',
                    'event_id'       => 'BIGINT(20) UNSIGNED NOT NULL',
                    'user_id'        => 'INT(10) UNSIGNED NOT NULL',
                    'title'          => 'VARCHAR(255) NOT NULL',
                    'abstract'       => 'TEXT NOT NULL',
                    'keywords'       => 'VARCHAR(255) DEFAULT NULL',
                    'topic'          => 'VARCHAR(255) DEFAULT NULL',
                    'file_path'      => 'VARCHAR(255) DEFAULT NULL',
                    'status'         => "ENUM('pending','reviewed','accepted','rejected') DEFAULT 'pending'",
                    'reviewer_notes' => 'TEXT DEFAULT NULL',
                    'submitted_at'   => 'DATETIME DEFAULT NULL',
                    'reviewed_at'    => 'DATETIME DEFAULT NULL',
                    'created_at'     => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at'     => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'UNIQUE KEY `uuid` (`uuid`)',
                    'KEY `idx_event_id` (`event_id`)',
                    'KEY `idx_user_id` (`user_id`)',
                    'KEY `idx_status` (`status`)',
                    'CONSTRAINT `fk_abstract_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
                    'CONSTRAINT `fk_abstract_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
                ],
            ],

            'payments' => [
                'columns' => [
                    'id'                  => 'INT(11) NOT NULL AUTO_INCREMENT',
                    'user_id'             => 'INT(11) NOT NULL',
                    'membership_id'       => 'INT(11) NOT NULL',
                    'event_id'            => 'INT(11) NOT NULL',
                    'amount'              => 'DECIMAL(10,2) NOT NULL',
                    'currency'            => "VARCHAR(10) DEFAULT 'KES'",
                    'payment_method'      => 'VARCHAR(50) DEFAULT NULL',
                    'provider'            => 'VARCHAR(50) DEFAULT NULL',
                    'provider_ref'        => 'VARCHAR(100) DEFAULT NULL',
                    'status'              => "ENUM('pending','paid','failed','cancelled') DEFAULT 'pending'",
                    'checkout_request_id' => 'VARCHAR(100) DEFAULT NULL',
                    'payment_token'       => 'VARCHAR(255) DEFAULT NULL',
                    'callback_payload'    => 'LONGTEXT DEFAULT NULL',
                    'paid_at'             => 'DATETIME DEFAULT NULL',
                    'created_at'          => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                    'updated_at'          => 'DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                ],
            ],

            // Written by App\Services\LogService on login / logout.
            'admin_logs' => [
                'columns' => [
                    'id'           => 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'uid'          => 'INT(10) UNSIGNED NOT NULL',
                    'action'       => 'VARCHAR(255) NOT NULL',
                    'date_created' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'KEY `uid` (`uid`)',
                    'KEY `date_created` (`date_created`)',
                ],
            ],

            'user_logs' => [
                'columns' => [
                    'id'           => 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT',
                    'uid'          => 'INT(10) UNSIGNED NOT NULL',
                    'action'       => 'VARCHAR(255) NOT NULL',
                    'date_created' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
                ],
                'keys' => [
                    'PRIMARY KEY (`id`)',
                    'KEY `uid` (`uid`)',
                    'KEY `date_created` (`date_created`)',
                ],
            ],
        ];
    }

    public function up()
    {
        foreach ($this->schema() as $table => $def) {
            $name = $this->db->prefixTable($table);

            if (! $this->db->tableExists($table, false)) {
                $this->createTable($name, $def);
                $this->say("  created  {$table}");

                continue;
            }

            $existing = $this->db->getFieldNames($table);
            $added    = [];

            foreach ($def['columns'] as $column => $sql) {
                if (in_array($column, $existing, true)) {
                    continue;
                }

                $this->db->query("ALTER TABLE `{$name}` ADD COLUMN `{$column}` {$sql}");
                $added[] = $column;
            }

            $this->say($added
                ? "  updated  {$table} (added: " . implode(', ', $added) . ')'
                : "  skipped  {$table} (already up to date)");
        }
    }

    /**
     * Intentionally a no-op: this migration adopts tables that hold live
     * production data, so rolling it back must never drop anything.
     */
    public function down()
    {
    }

    private function createTable(string $name, array $def): void
    {
        $lines = [];

        foreach ($def['columns'] as $column => $sql) {
            $lines[] = "`{$column}` {$sql}";
        }

        $lines = array_merge($lines, $def['keys']);

        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `{$name}` (\n  " . implode(",\n  ", $lines) . "\n) " . self::TABLE_OPTIONS
        );
    }

    private function say(string $message): void
    {
        if (is_cli()) {
            CLI::write($message);
        }
    }
}
