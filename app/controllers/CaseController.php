<?php
class CaseController {
    private function checkAuth() { /* same */ }

    public function index() {
        $this->checkAuth();
        $caseModel = new Case_();
        $grouped = $caseModel->getByStatus();
        require_once BASE_PATH . '/app/views/cases/index.php';
    }

    public function show($id) {
        $this->checkAuth();
        $caseModel = new Case_();
        $case = $caseModel->find($id);
        if (!$case) { http_response_code(404); echo "Case not found"; return; }

        // Load related claim and owner
        $claimModel = new Claim();
        $claim = $claimModel->find($case['claim_id']);
        $owner = null;
        if ($case['owner_id']) {
            $ownerModel = new Owner();
            $owner = $ownerModel->find($case['owner_id']);
        }

        $history = (new ClaimHistory())->forCase($id);
        $outreach = (new Outreach())->forCase($id);

        require_once BASE_PATH . '/app/views/cases/show.php';
    }

    public function updateStatus($id) {
        $this->checkAuth();
        $newStatus = $_POST['status'] ?? '';
        $notes = $_POST['notes'] ?? '';
        $caseModel = new Case_();
        $success = $caseModel->transition($id, $newStatus, $_SESSION['user_name'], $notes);
        if ($success) {
            $_SESSION['success'] = "Case moved to $newStatus";
        } else {
            $_SESSION['error'] = "Invalid status transition";
        }
        header("Location: /cases/$id");
    }

    public function create() {
        $this->checkAuth();
        $claimId = $_POST['claim_id'] ?? 0;
        $claimModel = new Claim();
        $claim = $claimModel->find($claimId);
        if (!$claim) { $_SESSION['error'] = "Claim not found"; header('Location: /claims'); return; }

        $score = OpportunityScorer::score($claim, []);
        $caseModel = new Case_();
        $caseId = $caseModel->insert([
            'claim_id' => $claimId,
            'lead_grade' => $score['lead_grade'],
            'opportunity_score' => $score['opportunity_score'],
            'value_score' => $score['value_score'],
            'match_score' => $score['match_score'],
            'contact_score' => $score['contact_score'],
            'complexity_score' => $score['complexity_score'],
            'status' => 'new',
        ]);
        $_SESSION['success'] = "Case created with grade {$score['lead_grade']}";
        header("Location: /cases/$caseId");
    }
}