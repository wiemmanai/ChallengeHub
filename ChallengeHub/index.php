<?php
// Front Controller / Router - ChallengeHub
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Générer un token CSRF si absent
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Charger les contrôleurs
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ChallengeController.php';
require_once __DIR__ . '/controllers/SubmissionController.php';
require_once __DIR__ . '/controllers/CommentController.php';
require_once __DIR__ . '/controllers/VoteController.php';
require_once __DIR__ . '/controllers/AdminController.php';

// Récupérer l'action demandée
$action = $_GET['action'] ?? 'challenges';

// Routage
switch ($action) {
    // ---- Utilisateurs ----
    case 'register':
        $ctrl = new UserController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->register();
        }
        else {
            $ctrl->registerForm();
        }
        break;

    case 'login':
        $ctrl = new UserController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->login();
        }
        else {
            $ctrl->loginForm();
        }
        break;

    case 'logout':
        $ctrl = new UserController();
        $ctrl->logout();
        break;

    case 'profile':
        $ctrl = new UserController();
        $ctrl->profile();
        break;

    case 'update_profile':
        $ctrl = new UserController();
        $ctrl->updateProfile();
        break;

    case 'change_password':
        $ctrl = new UserController();
        $ctrl->changePassword();
        break;

    case 'delete_account':
        $ctrl = new UserController();
        $ctrl->deleteAccount();
        break;

    // ---- Challenges ----
    case 'challenges':
        $ctrl = new ChallengeController();
        $ctrl->index();
        break;

    case 'show_challenge':
        $ctrl = new ChallengeController();
        $ctrl->show();
        break;

    case 'create_challenge':
        $ctrl = new ChallengeController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->create();
        }
        else {
            $ctrl->createForm();
        }
        break;

    case 'edit_challenge':
        $ctrl = new ChallengeController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update();
        }
        else {
            $ctrl->editForm();
        }
        break;

    case 'delete_challenge':
        $ctrl = new ChallengeController();
        $ctrl->delete();
        break;

    // ---- Soumissions ----
    case 'create_submission':
        $ctrl = new SubmissionController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->create();
        }
        else {
            $ctrl->createForm();
        }
        break;

    case 'edit_submission':
        $ctrl = new SubmissionController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update();
        }
        else {
            $ctrl->editForm();
        }
        break;

    case 'delete_submission':
        $ctrl = new SubmissionController();
        $ctrl->delete();
        break;

    // ---- Commentaires ----
    case 'add_comment':
        $ctrl = new CommentController();
        $ctrl->create();
        break;

    // ---- Votes ----
    case 'vote':
        $ctrl = new VoteController();
        $ctrl->toggle();
        break;

    // ---- Classement ----
    case 'leaderboard':
        require_once __DIR__ . '/models/Submission.php';
        $submissionModel = new Submission();
        $topSubmissions = $submissionModel->getTopRated(20);
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/views/leaderboard.php';
        break;

    // ---- Admin ----
    case 'admin_dashboard':
        $ctrl = new AdminController();
        $ctrl->dashboard();
        break;

    case 'admin_delete_user':
        $ctrl = new AdminController();
        $ctrl->deleteUser();
        break;

    case 'admin_challenges':
        $ctrl = new AdminController();
        $ctrl->challenges();
        break;

    case 'admin_delete_challenge':
        $ctrl = new AdminController();
        $ctrl->deleteChallenge();
        break;

    case 'admin_submissions':
        $ctrl = new AdminController();
        $ctrl->submissions();
        break;

    case 'admin_delete_submission':
        $ctrl = new AdminController();
        $ctrl->deleteSubmission();
        break;

    case 'admin_comments':
        $ctrl = new AdminController();
        $ctrl->comments();
        break;

    case 'admin_delete_comment':
        $ctrl = new AdminController();
        $ctrl->deleteComment();
        break;

    // ---- Par défaut ----
    default:
        $ctrl = new ChallengeController();
        $ctrl->index();
        break;
}
