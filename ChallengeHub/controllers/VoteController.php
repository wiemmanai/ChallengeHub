<?php
require_once __DIR__ . '/../models/Vote.php';

class VoteController
{

    private $voteModel;

    public function __construct()
    {
        $this->voteModel = new Vote();
    }

    // Voter / Enlever le vote (AJAX compatible)
    public function toggle()
    {
        if (!isset($_SESSION['user_id'])) {
            if ($this->isAjax()) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Non connecté']);
                exit;
            }
            header('Location: index.php?action=login');
            exit;
        }

        $submission_id = intval($_POST['submission_id'] ?? 0);
        $challenge_id = intval($_POST['challenge_id'] ?? 0);

        if ($submission_id <= 0) {
            header('Location: index.php?action=challenges');
            exit;
        }

        // Vérification CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            if ($this->isAjax()) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'CSRF invalide']);
                exit;
            }
            die('Erreur CSRF détectée.');
        }

        $voted = $this->voteModel->toggle($_SESSION['user_id'], $submission_id);
        $count = $this->voteModel->countBySubmission($submission_id);

        if ($this->isAjax()) {
            header('Content-Type: application/json');
            echo json_encode([
                'voted' => $voted,
                'count' => $count
            ]);
            exit;
        }

        header('Location: index.php?action=show_challenge&id=' . $challenge_id . '#submission-' . $submission_id);
        exit;
    }

    private function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
