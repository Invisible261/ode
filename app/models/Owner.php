<?php
// ============================================================
// ODE — Owner Model
// ============================================================

class Owner extends Model {
    protected string $table = 'owners';

    public function getWithCompany(int $ownerId): ?array {
        $rows = $this->query(
            "SELECT o.*, co.name AS company_name, co.registration_number,
                    co.entity_status, co.contact_name, co.contact_title,
                    co.contact_email, co.website AS company_website
             FROM owners o
             LEFT JOIN companies co ON co.owner_id = o.id
             WHERE o.id = ?",
            [$ownerId]
        );
        return $rows[0] ?? null;
    }

    public function searchByName(string $name): array {
        return $this->query(
            "SELECT * FROM owners WHERE full_name LIKE ? ORDER BY match_confidence DESC LIMIT 20",
            ['%' . $name . '%']
        );
    }

    public function getHighConfidence(int $minConfidence = 75): array {
        return $this->query(
            "SELECT * FROM owners WHERE match_confidence >= ? ORDER BY match_confidence DESC",
            [$minConfidence]
        );
    }
}


// ============================================================
// ODE — ClaimHistory Model
// ============================================================

class ClaimHistory extends Model {
    protected string $table = 'claim_history';

    public function forCase(int $caseId): array {
        return $this->query(
            "SELECT * FROM claim_history WHERE case_id = ? ORDER BY changed_at ASC",
            [$caseId]
        );
    }
}


// ============================================================
// ODE — Outreach Model
// ============================================================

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
             JOIN cases  c  ON c.id  = o.case_id
             JOIN claims cl ON cl.id = c.claim_id
             WHERE o.follow_up_due <= CURDATE() AND o.status = 'sent'
             ORDER BY o.follow_up_due ASC"
        );
    }
}


// ============================================================
// ODE — Agreement Model
// ============================================================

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
             JOIN cases  c  ON c.id  = a.case_id
             JOIN claims cl ON cl.id = c.claim_id
             WHERE a.payment_status = 'pending'
             ORDER BY a.signed_at DESC"
        );
    }
}
