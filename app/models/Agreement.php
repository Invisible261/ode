<?php
class Agreement extends Model {
    protected string $table = 'agreements';

    public function getTotalRevenue(): float {
        $row = $this->query(
            "SELECT SUM(fee_amount) AS total FROM agreements WHERE payment_status = 'paid'"
        );
        return (float) ($row[0]['total'] ?? 0);
    }

    public function getPending(): array {
        return $this->query(
            "SELECT a.*, c.status AS case_status, cl.owner_name, cl.state
             FROM agreements a
             JOIN cases c ON c.id = a.case_id
             JOIN claims cl ON cl.id = c.claim_id
             WHERE a.payment_status = 'pending'
             ORDER BY a.signed_at DESC"
        );
    }
}