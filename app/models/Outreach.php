<?php
class Outreach extends Model {
    protected string $table = 'outreach';

    public function forCase(int $caseId): array {
        return $this->query(
            "SELECT * FROM outreach WHERE case_id = ? ORDER BY created_at DESC",
            [$caseId]
        );
    }

    public function getDueFollowUps(): array {
        return $this->query(
            "SELECT o.*, c.id AS case_id, cl.owner_name, cl.value_estimate
             FROM outreach o
             JOIN cases c ON c.id = o.case_id
             JOIN claims cl ON cl.id = c.claim_id
             WHERE o.follow_up_due <= CURDATE() AND o.status = 'sent'
             ORDER BY o.follow_up_due ASC"
        );
    }
}