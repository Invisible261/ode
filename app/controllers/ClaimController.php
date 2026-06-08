<?php
class ClaimController {
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();
        $claimModel = new Claim();
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 25;
        $offset = ($page - 1) * $perPage;
        $claims = $claimModel->all([], $perPage, $offset);
        $total = $claimModel->count();
        require_once BASE_PATH . '/app/views/claims/index.php';
    }

    public function show($id) {
        $this->checkAuth();
        $claimModel = new Claim();
        $claim = $claimModel->find($id);
        if (!$claim) {
            http_response_code(404);
            echo "Claim not found";
            return;
        }
        require_once BASE_PATH . '/app/views/claims/show.php';
    }

    public function importForm() {
        $this->checkAuth();
        require_once BASE_PATH . '/app/views/claims/import.php';
    }

    public function import() {
        $this->checkAuth();
        if ($_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Upload failed';
            header('Location: /claims/import');
            return;
        }

        $tmpName = $_FILES['csv_file']['tmp_name'];
        $state = $_POST['state'] ?? 'Unknown';

        $records = $this->parseCsv($tmpName, $state);
        $inserted = 0;
        $caseModel = new Case_();
        foreach ($records as $rec) {
            $claimModel = new Claim();
            $id = $claimModel->insert($rec);
            if ($id) $inserted++;

            // Auto-create case for claims >= $500
            if (($rec['value_estimate'] ?? 0) >= 500) {
                $score = OpportunityScorer::score($rec, []);
                $caseModel->insert([
                    'claim_id' => $id,
                    'lead_grade' => $score['lead_grade'],
                    'opportunity_score' => $score['opportunity_score'],
                    'value_score' => $score['value_score'],
                    'match_score' => $score['match_score'],
                    'contact_score' => $score['contact_score'],
                    'complexity_score' => $score['complexity_score'],
                    'status' => 'new',
                ]);
            }
        }

        $_SESSION['success'] = "Imported $inserted claims";
        header('Location: /claims');
    }

    private function parseCsv($filepath, $state) {
        $rows = array_map('str_getcsv', file($filepath));
        $header = array_shift($rows);
        $header = array_map('strtolower', $header);

        $normalized = [];
        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            $record = [
                'owner_name' => $data['owner_name'] ?? $data['owner'] ?? $data['property_owner'] ?? '',
                'company_name' => $data['company_name'] ?? $data['company'] ?? null,
                'state' => $state,
                'city' => $data['city'] ?? null,
                'zip' => $data['zip'] ?? $data['zip_code'] ?? null,
                'property_type' => $data['property_type'] ?? $data['type'] ?? 'Unknown',
                'value_estimate' => $this->parseAmount($data['amount'] ?? $data['value'] ?? $data['reported_amount'] ?? 0),
                'value_range' => $data['value_range'] ?? null,
                'entity_type' => $this->detectEntityType($record['owner_name']),
                'status' => 'new',
                'imported_at' => date('Y-m-d H:i:s'),
            ];
            if (!empty($record['owner_name'])) $normalized[] = $record;
        }
        return $normalized;
    }

    private function parseAmount($str) {
        $clean = preg_replace('/[^0-9.-]/', '', $str);
        return floatval($clean);
    }

    private function detectEntityType($name) {
        $companyKeywords = ['LLC', 'Inc', 'Corp', 'Ltd', 'LP', 'LLP', 'Co', 'Company'];
        foreach ($companyKeywords as $kw) {
            if (stripos($name, $kw) !== false) return 'company';
        }
        return 'individual';
    }
}