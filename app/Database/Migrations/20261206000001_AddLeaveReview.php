<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Review metadata for leave requests.
 *
 * The leave register only stored a status, so a decided request could not name
 * its reviewer, its decision date, or the reason for a rejection. The review
 * queue and the document archive both read these columns.
 */
class AddLeaveReview extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('leave_requests', [
            'reviewed_by' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true, 'after' => 'submitted_by'],
            'reviewed_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'reviewed_by'],
            'review_remarks' => ['type' => 'TEXT', 'null' => true, 'after' => 'reviewed_at'],
        ]);
        $this->forge->addKey('reviewed_by', 'leave_requests', false, false, 'idx_leave_reviewer');
        $this->forge->addForeignKey('reviewed_by', 'users', 'id', '', 'RESTRICT', 'fk_leave_reviewer', 'leave_requests');
    }

    public function down(): void
    {
        $this->forge->dropForeignKey('leave_requests', 'fk_leave_reviewer');
        $this->forge->dropKey('leave_requests', 'idx_leave_reviewer');
        $this->forge->dropColumn('leave_requests', ['reviewed_by', 'reviewed_at', 'review_remarks']);
    }
}
