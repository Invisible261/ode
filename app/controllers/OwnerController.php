<?php
class OwnerController {
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();
        $ownerModel = new Owner();
        $search = $_GET['search'] ?? '';
        if ($search) {
            $owners = $ownerModel->searchByName($search);
        } else {
            $owners = $ownerModel->all([], 50);
        }
        require_once BASE_PATH . '/app/views/owners/index.php';
    }

    public function show($id) {
        $this->checkAuth();
        $ownerModel = new Owner();
        $owner = $ownerModel->getWithCompany($id);
        if (!$owner) { http_response_code(404); echo "Owner not found"; return; }

        $caseModel = new Case_();
        $cases = $caseModel->query("SELECT * FROM cases WHERE owner_id = ?", [$id]);

        require_once BASE_PATH . '/app/views/owners/show.php';
    }

    public function createForm() {
        $this->checkAuth();
        require_once BASE_PATH . '/app/views/owners/new.php';
    }

    public function create() {
        $this->checkAuth();
        $ownerModel = new Owner();
        $id = $ownerModel->insert([
            'full_name' => $_POST['full_name'],
            'type' => $_POST['type'],
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'current_address' => $_POST['address'] ?? null,
            'city' => $_POST['city'] ?? null,
            'state' => $_POST['state'] ?? null,
            'match_confidence' => (int)($_POST['confidence'] ?? 0),
            'located_at' => date('Y-m-d H:i:s'),
        ]);
        $_SESSION['success'] = "Owner created successfully";
        header("Location: /owners/$id");
    }

    public function update($id) {
        $this->checkAuth();
        $ownerModel = new Owner();
        $ownerModel->update($id, [
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'current_address' => $_POST['address'] ?? null,
            'city' => $_POST['city'] ?? null,
            'state' => $_POST['state'] ?? null,
            'match_confidence' => (int)($_POST['confidence'] ?? 0),
        ]);
        $_SESSION['success'] = "Owner updated";
        header("Location: /owners/$id");
    }
}