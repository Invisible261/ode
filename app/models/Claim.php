<?php
// ============================================================
// ODE — Claim Model
// ============================================================

class Claim extends Model {
    protected string $table = 'claims';

    // Get claims ready for processing (new, not yet matched)
    public function getPending(int $limit = 50): array {
        return $this->query(
            "SELECT * FROM claims WHERE status = 'new' ORDER BY value_estimate DESC LIMIT ?",
            [$limit]
        );
    }

    // Get high-value claims above a threshold
    public function getHighValue(float $minValue = 1000.00): array {
        return $this->query(
            "SELECT * FROM claims WHERE value_estimate >= ? AND status != 'duplicate' ORDER BY value_estimate DESC",
            [$minValue]
        );
    }

    // Stats for dashboard
    public function getStatsByState(): array {
        return $this->query(
            "SELECT state, COUNT(*) AS total, SUM(value_estimate) AS total_value
             FROM claims GROUP BY state ORDER BY total_value DESC"
        );
    }

    public function markAsDuplicate(int $id): bool {
        return $this->update($id, ['status' => 'duplicate']);
    }
}
