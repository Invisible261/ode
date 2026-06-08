<?php
// ============================================================
// ODE — Case Model
// ============================================================

class Case_ extends Model {
    protected string $table = 'cases';

    // Valid status transitions
    private const WORKFLOW = [
        'new'              => ['researching'],
        'researching'      => ['located', 'closed_lost'],
        'located'          => ['contacted', 'closed_lost'],
        'contacted'        => ['interested', 'closed_lost'],
        'interested'       => ['agreement_signed', 'closed_lost'],
        'agreement_signed' => ['claim_submitted'],
        'claim_submitted'  => ['recovered', 'closed_lost'],
        'recovered'        => [],
        'closed_lost'      => [],
        'duplicate'        => [],
    ];

    // Get cases for the Kanban board (grouped by status)
    public function getByStatus(): array {
        $rows = $this->query(
            "SELECT c.*, cl.owner_name, cl.company_name, cl.state, cl.property_type,
                    cl.value_estimate, o.full_name AS owner_full_name, o.email AS owner_email
             FROM cases c
             LEFT JOIN claims  cl ON cl.id = c.claim_id
             LEFT JOIN owners  o  ON o.id  = c.owner_id
             ORDER BY c.opportunity_score DESC"
        );
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['status']][] = $row;
        }
        return $grouped;
    }

    // Move a case to the next status, log history
    public function transition(int $caseId, string $newStatus, string $triggeredBy = 'user', string $notes = ''): bool {
        $case = $this->find($caseId);
        if (!$case) return false;

        $old = $case['status'];
        if (!in_array($newStatus, self::WORKFLOW[$old] ?? [])) {
            return false; // Invalid transition
        }

        $this->update($caseId, ['status' => $newStatus]);

        // Log to claim_history
        $history = new ClaimHistory();
        $history->insert([
            'case_id'    => $caseId,
            'old_status' => $old,
            'new_status' => $newStatus,
            'changed_by' => $triggeredBy,
            'trigger'    => $triggeredBy,
            'notes'      => $notes,
        ]);

        return true;
    }

    // Dashboard summary stats
    public function getSummaryStats(): array {
        return $this->query(
            "SELECT
                COUNT(*) AS total_cases,
                SUM(CASE WHEN status = 'recovered'         THEN 1 ELSE 0 END) AS recovered,
                SUM(CASE WHEN status = 'contacted'         THEN 1 ELSE 0 END) AS contacted,
                SUM(CASE WHEN status = 'agreement_signed'  THEN 1 ELSE 0 END) AS agreements,
                SUM(CASE WHEN status NOT IN ('closed_lost','duplicate') THEN 1 ELSE 0 END) AS active,
                AVG(opportunity_score) AS avg_score
             FROM cases"
        )[0] ?? [];
    }

    // Get top-graded cases
    public function getTopLeads(int $limit = 20): array {
        return $this->query(
            "SELECT c.*, cl.owner_name, cl.value_estimate, cl.state
             FROM cases c
             LEFT JOIN claims cl ON cl.id = c.claim_id
             WHERE c.lead_grade IN ('A','B') AND c.status NOT IN ('recovered','closed_lost')
             ORDER BY c.opportunity_score DESC
             LIMIT ?",
            [$limit]
        );
    }
}
