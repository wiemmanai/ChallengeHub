<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Challenge.php';
require_once __DIR__ . '/../models/Submission.php';
require_once __DIR__ . '/../models/Comment.php';

class AdminController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        // Vérification de sécurité: seul un admin peut accéder
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = "Accès refusé. Vous devez être administrateur.";
            header('Location: index.php?action=challenges');
            exit;
        }
    }

    // Afficher le tableau de bord (liste des utilisateurs)
    public function dashboard()
    {
        $users = $this->userModel->findAll();
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    // Supprimer un utilisateur (par l'administrateur)
    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_dashboard');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['user_id'] ?? 0);

        if ($id > 0) {
            // Ne pas permettre à l'admin de se supprimer lui-même (facultatif mais recommandé)
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error'] = "Vous ne pouvez pas supprimer votre propre compte admin.";
            }
            else {
                $this->userModel->delete($id);
                $_SESSION['success'] = "Utilisateur supprimé avec succès.";
            }
        }

        header('Location: index.php?action=admin_dashboard');
        exit;
    }

    // --- Gestion des Challenges ---
    public function challenges()
    {
        $challengeModel = new Challenge();
        $challenges = $challengeModel->findAll();
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/admin/challenges.php';
    }

    public function deleteChallenge()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_challenges');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['challenge_id'] ?? 0);

        if ($id > 0) {
            $challengeModel = new Challenge();
            $challengeModel->delete($id);
            $_SESSION['success'] = "Challenge supprimé avec succès.";
        }

        header('Location: index.php?action=admin_challenges');
        exit;
    }

    // --- Gestion des Participations ---
    public function submissions()
    {
        $submissionModel = new Submission();
        $submissions = $submissionModel->findAll();
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/admin/submissions.php';
    }

    public function deleteSubmission()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_submissions');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['submission_id'] ?? 0);

        if ($id > 0) {
            $submissionModel = new Submission();
            $submissionModel->delete($id);
            $_SESSION['success'] = "Participation supprimée avec succès.";
        }

        header('Location: index.php?action=admin_submissions');
        exit;
    }

    // --- Gestion des Commentaires ---
    public function comments()
    {
        $commentModel = new Comment();
        $comments = $commentModel->findAll();
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/admin/comments.php';
    }

    public function deleteComment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_comments');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $id = intval($_POST['comment_id'] ?? 0);

        if ($id > 0) {
            $commentModel = new Comment();
            $commentModel->delete($id);
            $_SESSION['success'] = "Commentaire supprimé avec succès.";
        }

        header('Location: index.php?action=admin_comments');
        exit;
    }
}
