<?php
require_once __DIR__ . '/../models/Challenge.php';

class ChallengeController
{

    private $challengeModel;

    public function __construct()
    {
        $this->challengeModel = new Challenge();
    }

    //  tous les challenges acceuil
    public function index()
    {
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? '';
        $sort = $_GET['sort'] ?? 'date';

        if (!empty($keyword) || !empty($category) || $sort !== 'date') {
            $challenges = $this->challengeModel->search($keyword, $category, $sort);
        }
        else {
            $challenges = $this->challengeModel->findAll();
        }

        $categories = $this->challengeModel->getCategories();
        require __DIR__ . '/../views/challenges/index.php';
    }

    // Afficher un challenge
    public function show()
    {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=challenges');
            exit;
        }

        $challenge = $this->challengeModel->findById($id);
        if (!$challenge) {
            header('Location: index.php?action=challenges');
            exit;
        }

        
        require_once __DIR__ . '/../models/Submission.php';
        require_once __DIR__ . '/../models/Vote.php';
        require_once __DIR__ . '/../models/Comment.php';

        $submissionModel = new Submission();
        $commentModel = new Comment();
        $voteModel = new Vote();

        $submissions = $submissionModel->findByChallenge($id);

        //  vérifier si l'utilisateur a voté
        $userId = $_SESSION['user_id'] ?? 0;
        foreach ($submissions as &$sub) {
            $sub['has_voted'] = $userId ? $voteModel->hasVoted($userId, $sub['id']) : false;
            $sub['comments'] = $commentModel->findBySubmission($sub['id']);
        }

        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/challenges/show.php';
    }

    // Formulaire de création
    public function createForm()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/challenges/create.php';
    }

    // Traiter la création
    public function create()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=create_challenge');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $deadline = $_POST['deadline'] ?? '';
        $errors = [];
        $image = null;

        if (empty($title))
            $errors[] = "Le titre est obligatoire.";
        if (empty($description))
            $errors[] = "La description est obligatoire.";
        if (empty($category))
            $errors[] = "La catégorie est obligatoire.";
        if (empty($deadline))
            $errors[] = "La date limite est obligatoire.";

        // Upload image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'challenge_' . time() . '_' . uniqid() . '.' . $ext;
                $destination = __DIR__ . '/../public/images/uploads/' . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $destination);
                $image = $filename;
            }
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/challenges/create.php';
            return;
        }

        $this->challengeModel->create($title, $description, $category, $deadline, $image, $_SESSION['user_id']);
        $_SESSION['success'] = "Challenge créé avec succès !";
        header('Location: index.php?action=challenges');
        exit;
    }

    // Formulaire de modification
    public function editForm()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = intval($_GET['id'] ?? 0);
        $challenge = $this->challengeModel->findById($id);

        if (!$challenge || $challenge['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/challenges/edit.php';
    }

    // Traiter la modification
    public function update()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=challenges');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['id'] ?? 0);
        $challenge = $this->challengeModel->findById($id);

        if (!$challenge || $challenge['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $deadline = $_POST['deadline'] ?? '';
        $image = null;
        $errors = [];

        if (empty($title))
            $errors[] = "Le titre est obligatoire.";
        if (empty($description))
            $errors[] = "La description est obligatoire.";
        if (empty($category))
            $errors[] = "La catégorie est obligatoire.";
        if (empty($deadline))
            $errors[] = "La date limite est obligatoire.";

        // Upload nouvelle image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'challenge_' . time() . '_' . uniqid() . '.' . $ext;
                $destination = __DIR__ . '/../public/images/uploads/' . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $destination);
                $image = $filename;
            }
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/challenges/edit.php';
            return;
        }

        $this->challengeModel->update($id, $title, $description, $category, $deadline, $image);
        $_SESSION['success'] = "Challenge mis à jour avec succès !";
        header('Location: index.php?action=show_challenge&id=' . $id);
        exit;
    }

    // Supprimer un challenge
    public function delete()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=challenges');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['id'] ?? 0);
        $challenge = $this->challengeModel->findById($id);

        if (!$challenge || $challenge['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $this->challengeModel->delete($id);
        $_SESSION['success'] = "Challenge supprimé.";
        header('Location: index.php?action=challenges');
        exit;
    }
}
