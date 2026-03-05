<?php
require_once __DIR__ . '/../config/database.php';

class Vote
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function toggle($user_id, $submission_id)
    {
        if ($this->hasVoted($user_id, $submission_id)) {
            $stmt = $this->pdo->prepare("DELETE FROM votes WHERE user_id = ? AND submission_id = ?");
            $stmt->execute([$user_id, $submission_id]);
            return false; // vote removed
        }
        else {
            $stmt = $this->pdo->prepare("INSERT INTO votes (user_id, submission_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $submission_id]);
            return true; // vote added
        }
    }

    public function hasVoted($user_id, $submission_id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM votes WHERE user_id = ? AND submission_id = ?");
        $stmt->execute([$user_id, $submission_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function countBySubmission($submission_id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM votes WHERE submission_id = ?");
        $stmt->execute([$submission_id]);
        return $stmt->fetchColumn();
    }
}
