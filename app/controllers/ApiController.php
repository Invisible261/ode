<?php
class ApiController {
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
    }

    public function stats() {
        $this->checkAuth();
        $caseModel = new Case_();
        $claimModel = new Claim();
        $agreementModel = new Agreement();

        $stats = $caseModel->getSummaryStats();
        $stateStats = $claimModel->getStatsByState();

        echo json_encode([
            'total_claims' => $claimModel->count(),
            'active_cases' => $stats['active'] ?? 0,
            'pipeline_value' => $this->getPipelineValue($caseModel),
            'agreements' => $caseModel->query("SELECT COUNT(*) as cnt FROM cases WHERE status = 'agreement_signed'")[0]['cnt'] ?? 0,
            'revenue_earned' => $agreementModel->getTotalRevenue(),
            'state_breakdown' => $stateStats,
        ]);
    }

    public function topLeads() {
        $this->checkAuth();
        $caseModel = new Case_();
        $leads = $caseModel->getTopLeads(10);
        echo json_encode($leads);
    }

    public function followUps() {
        $this->checkAuth();
        $outreach = new Outreach();
        $items = $outreach->getDueFollowUps();
        echo json_encode($items);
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
}