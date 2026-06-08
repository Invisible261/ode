<?php
class ClaimHistory extends Model {
    protected string $table = 'claim_history';
    public function forCase(int $caseId): array {
        return $this->query("SELECT * FROM claim_history WHERE case_id = ? ORDER BY changed_at ASC", [$caseId]);
    }
}
