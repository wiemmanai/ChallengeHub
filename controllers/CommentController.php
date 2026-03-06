<?php
require_once __DIR__ . '/../models/Comment.php';

class CommentController
{

    private $commentModel;

    public function __construct()
    {
        $this->commentModel = new Comment();
    }

    // Ajout comment
    public function create()
    {  //  use cnt ou non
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

        $submission_id = intval($_POST['submission_id'] ?? 0);
        $challenge_id = intval($_POST['challenge_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if (!empty($content) && $submission_id > 0) {
            $this->commentModel->create($content, $_SESSION['user_id'], $submission_id);
            $_SESSION['success'] = "Commentaire ajouté !";
        }

        header('Location: index.php?action=show_challenge&id=' . $challenge_id . '#submission-' . $submission_id);
        exit;
    }
}
