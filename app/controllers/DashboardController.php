<?php
class DashboardController {
    public function index() {
        $this->checkAuth();

        $caseModel = new Case_();
        $claimModel = new Claim();
        $agreementModel = new Agreement();

        $stats = $caseModel->getSummaryStats();
        $totalClaims = $claimModel->count();
        $activeCases = $stats['active'] ?? 0;
        $pipelineValue = $this->getPipelineValue($caseModel);
        $agreementsCount = $caseModel->query(
            "SELECT COUNT(*) as cnt FROM cases WHERE status = 'agreement_signed'"
        )[0]['cnt'] ?? 0;
        $revenueEarned = $agreementModel->getTotalRevenue();

        // Additional stats from claims
        $newClaimsThisWeek = $claimModel->query(
            "SELECT COUNT(*) as cnt FROM claims WHERE WEEK(imported_at) = WEEK(CURDATE())"
        )[0]['cnt'] ?? 0;

        $kpis = [
            'total_claims' => $totalClaims,
            'active_cases' => $activeCases,
            'pipeline_value' => $pipelineValue,
            'agreements' => $agreementsCount,
            'revenue_earned' => $revenueEarned,
            'new_claims_week' => $newClaimsThisWeek,
        ];

        // Top leads for the table
        $topLeads = $caseModel->getTopLeads(5);

        // Follow-up items (from outreach model)
        $followUpModel = new Outreach();
        $followUps = $followUpModel->getDueFollowUps();

        // State chart data
        $stateStats = $claimModel->getStatsByState();

        require_once BASE_PATH . '/app/views/dashboard/index.php';
    }

    private function getPipelineValue($caseModel) {
        $res = $caseModel->query(
            "SELECT SUM(cl.value_estimate) as total
             FROM cases c
             JOIN claims cl ON cl.id = c.claim_id
             WHERE c.status NOT IN ('recovered','closed_lost','duplicate')"
        );
        return $res[0]['total'] ?? 0;
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
}