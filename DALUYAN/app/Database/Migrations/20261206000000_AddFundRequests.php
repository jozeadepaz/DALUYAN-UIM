<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFundRequests extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'request_code' => ['type' => 'VARCHAR', 'constraint' => 32],
            'submitter_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'submitter_email' => ['type' => 'VARCHAR', 'constraint' => 254],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'event_name' => ['type' => 'VARCHAR', 'constraint' => 180],
            'complete_event_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'project_head_name' => ['type' => 'VARCHAR', 'constraint' => 200],
            'project_head_position' => ['type' => 'VARCHAR', 'constraint' => 120],
            'resolution_file' => ['type' => 'VARCHAR', 'constraint' => 255],
            'esignature_file' => ['type' => 'VARCHAR', 'constraint' => 255],
            'privacy_consent' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'released', 'rejected'], 'default' => 'pending'],
            'review_remarks' => ['type' => 'TEXT', 'null' => true],
            'reviewed_by' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'reviewed_at' => ['type' => 'DATETIME', 'null' => true],
            'confirmation_email_status' => ['type' => 'ENUM', 'constraint' => ['pending', 'sent', 'failed'], 'default' => 'pending'],
            'confirmation_sent_at' => ['type' => 'DATETIME', 'null' => true],
            'notification_email_status' => ['type' => 'ENUM', 'constraint' => ['pending', 'sent', 'failed'], 'default' => 'pending'],
            'notification_sent_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
            'updated_at' => ['type' => 'DATETIME', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('request_code', 'uq_fund_requests_code');
        $this->forge->addKey(['status', 'created_at'], false, false, 'idx_fund_requests_status_created');
        $this->forge->addKey(['submitter_id', 'created_at'], false, false, 'idx_fund_requests_submitter');
        $this->forge->addKey('reviewed_by', false, false, 'idx_fund_requests_reviewer');
        $this->forge->addForeignKey('submitter_id', 'users', 'id', '', 'RESTRICT', 'fk_fund_requests_submitter');
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', '', 'RESTRICT', 'fk_fund_requests_reviewer');
        $this->forge->createTable('fund_requests', true, ['ENGINE' => 'InnoDB', 'DEFAULT CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci']);
    }

    public function down(): void
    {
        $this->forge->dropTable('fund_requests', true);
    }
}
