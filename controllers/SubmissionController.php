<?php
require_once __DIR__ . '/../models/Submission.php';

class SubmissionController
{

    private $submissionModel;

    public function __construct()
    {
        $this->submissionModel = new Submission();
    }

    // Formulaire de soumission
    public function createForm()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $challenge_id = intval($_GET['challenge_id'] ?? 0);
        if ($challenge_id <= 0) {
            header('Location: index.php?action=challenges');
            exit;
        }

        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/submissions/create.php';
    }

    // Traitsoumission
    public function create()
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

        $challenge_id = intval($_POST['challenge_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $file_link = trim($_POST['file_link'] ?? '');
        $errors = [];
        $image = null;

        if (empty($description))
            $errors[] = "La description est obligatoire.";

        // Upload image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'submission_' . time() . '_' . uniqid() . '.' . $ext;
                $destination = __DIR__ . '/../public/images/uploads/' . $filename;
               // temporary to uplods 
                move_uploaded_file($_FILES['image']['tmp_name'], $destination);
                $image = $filename;
            }
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/submissions/create.php';
            return;
        }

        $this->submissionModel->create($description, $file_link, $image, $_SESSION['user_id'], $challenge_id);
        $_SESSION['success'] = "Participation soumise avec succès !";
        header('Location: index.php?action=show_challenge&id=' . $challenge_id);
        exit;
    }

    // Form  modif
    public function editForm()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = intval($_GET['id'] ?? 0);
        $submission = $this->submissionModel->findById($id);

        if (!$submission || $submission['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/submissions/edit.php';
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
        $submission = $this->submissionModel->findById($id);

        if (!$submission || $submission['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $description = trim($_POST['description'] ?? '');
        $file_link = trim($_POST['file_link'] ?? '');
        $image = null;
        $errors = [];

        if (empty($description))
            $errors[] = "La description est obligatoire.";

        // Upload nouvelle image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'submission_' . time() . '_' . uniqid() . '.' . $ext;
                $destination = __DIR__ . '/../public/images/uploads/' . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $destination);
                $image = $filename;
            }
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/submissions/edit.php';
            return;
        }

        $this->submissionModel->update($id, $description, $file_link, $image);
        $_SESSION['success'] = "Participation mise à jour !";
        header('Location: index.php?action=show_challenge&id=' . $submission['challenge_id']);
        exit;
    }

    // Supprimer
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
        $submission = $this->submissionModel->findById($id);

        if (!$submission || $submission['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = "Accès non autorisé.";
            header('Location: index.php?action=challenges');
            exit;
        }

        $challenge_id = $submission['challenge_id'];
        $this->submissionModel->delete($id);
        $_SESSION['success'] = "Participation supprimée.";
        header('Location: index.php?action=show_challenge&id=' . $challenge_id);
        exit;
    }
}
