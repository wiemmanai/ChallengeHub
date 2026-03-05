<?php
require_once __DIR__ . '/../config/database.php';

class Comment
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create($content, $user_id, $submission_id)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO comments (content, user_id, submission_id) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$content, $user_id, $submission_id]);
    }

    public function findBySubmission($submission_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, u.username, u.profile_image
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.submission_id = ?
             ORDER BY c.created_at ASC"
        );
        $stmt->execute([$submission_id]);
        return $stmt->fetchAll();
    }

    public function findAll()
    {
        $stmt = $this->pdo->query(
            "SELECT c.*, u.username, s.description as submission_desc, ch.title as challenge_title
             FROM comments c
             JOIN users u ON c.user_id = u.id
             JOIN submissions s ON c.submission_id = s.id
             JOIN challenges ch ON s.challenge_id = ch.id
             ORDER BY c.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM comments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
