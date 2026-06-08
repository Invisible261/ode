<?php
class OutreachController {
    private function checkAuth() { /* same */ }

    public function index() {
        $this->checkAuth();
        $outreachModel = new Outreach();
        $all = $outreachModel->query(
            "SELECT o.*, c.owner_name, c.state FROM outreach o
             JOIN cases cas ON cas.id = o.case_id
             JOIN claims c ON c.id = cas.claim_id
             ORDER BY o.created_at DESC"
        );
        require_once BASE_PATH . '/app/views/outreach/index.php';
    }

    public function generate() {
        $this->checkAuth();
        $caseId = $_POST['case_id'] ?? 0;
        $channel = $_POST['channel'] ?? 'email';

        $caseModel = new Case_();
        $case = $caseModel->find($caseId);
        if (!$case) { echo json_encode(['error' => 'Case not found']); return; }

        $claimModel = new Claim();
        $claim = $claimModel->find($case['claim_id']);

        $owner = null;
        if ($case['owner_id']) {
            $ownerModel = new Owner();
            $owner = $ownerModel->find($case['owner_id']);
        }

        $generator = new OutreachGenerator();
        $message = $generator->generate([
            'owner_name' => $claim['owner_name'],
            'entity_type' => $claim['entity_type'],
            'state' => $claim['state'],
            'property_type' => $claim['property_type'],
            'value_range' => $claim['value_range'] ?? '$' . number_format($claim['value_estimate'] ?? 0),
        ], $channel);

        echo json_encode(['message' => $message]);
    }



    // add function to show compose form with pre-filled message from generator

    public function composeForm() {
    $this->checkAuth();
    $caseId = $_GET['case_id'] ?? 0;
    $caseModel = new Case_();
    $case = $caseModel->find($caseId);
    if (!$case) { echo "Case not found"; return; }
    $claimModel = new Claim();
    $claim = $claimModel->find($case['claim_id']);
    $owner = null;
    if ($case['owner_id']) {
        $ownerModel = new Owner();
        $owner = $ownerModel->find($case['owner_id']);
    }
    require_once BASE_PATH . '/app/views/outreach/compose.php';
}



    public function send() {
        $this->checkAuth();
        $caseId = $_POST['case_id'];
        $channel = $_POST['channel'];
        $subject = $_POST['subject'] ?? '';
        $body = $_POST['body'];

        $outreach = new Outreach();
        $id = $outreach->insert([
            'case_id' => $caseId,
            'channel' => $channel,
            'subject' => $subject,
            'message_body' => $body,
            'direction' => 'outbound',
            'status' => 'sent',
            'sent_at' => date('Y-m-d H:i:s'),
            'is_ai_drafted' => isset($_POST['ai_drafted']) ? 1 : 0,
        ]);

        // Update case status to 'contacted' if it was 'located'
        $caseModel = new Case_();
        $case = $caseModel->find($caseId);
        if ($case['status'] === 'located') {
            $caseModel->transition($caseId, 'contacted', $_SESSION['user_name'], 'Outreach sent');
        }

        $_SESSION['success'] = "Message sent via $channel";
        header("Location: /cases/$caseId");
    }
}