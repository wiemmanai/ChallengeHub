<?php
require_once __DIR__ . '/../config/database.php';

class Submission
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create($description, $file_link, $image, $user_id, $challenge_id)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO submissions (description, file_link, image, user_id, challenge_id) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$description, $file_link, $image, $user_id, $challenge_id]);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.*, u.username,
                    (SELECT COUNT(*) FROM votes v WHERE v.submission_id = s.id) as vote_count
             FROM submissions s
             JOIN users u ON s.user_id = u.id
             WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByChallenge($challenge_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.*, u.username,
                    (SELECT COUNT(*) FROM votes v WHERE v.submission_id = s.id) as vote_count
             FROM submissions s
             JOIN users u ON s.user_id = u.id
             WHERE s.challenge_id = ?
             ORDER BY vote_count DESC, s.created_at DESC"
        );
        $stmt->execute([$challenge_id]);
        return $stmt->fetchAll();
    }

    public function findByUser($user_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.*, c.title as challenge_title,
                    (SELECT COUNT(*) FROM votes v WHERE v.submission_id = s.id) as vote_count
             FROM submissions s
             JOIN challenges c ON s.challenge_id = c.id
             WHERE s.user_id = ?
             ORDER BY s.created_at DESC"
        );
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getTopRated($limit = 10)
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.*, u.username, c.title as challenge_title,
                    (SELECT COUNT(*) FROM votes v WHERE v.submission_id = s.id) as vote_count
             FROM submissions s
             JOIN users u ON s.user_id = u.id
             JOIN challenges c ON s.challenge_id = c.id
             ORDER BY vote_count DESC, s.created_at ASC
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function findAll()
    {
        $stmt = $this->pdo->query(
            "SELECT s.*, u.username, c.title as challenge_title,
                    (SELECT COUNT(*) FROM votes v WHERE v.submission_id = s.id) as vote_count
             FROM submissions s
             JOIN users u ON s.user_id = u.id
             JOIN challenges c ON s.challenge_id = c.id
             ORDER BY s.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function update($id, $description, $file_link, $image = null)
    {
        if ($image) {
            $stmt = $this->pdo->prepare(
                "UPDATE submissions SET description = ?, file_link = ?, image = ? WHERE id = ?"
            );
            return $stmt->execute([$description, $file_link, $image, $id]);
        }
        else {
            $stmt = $this->pdo->prepare(
                "UPDATE submissions SET description = ?, file_link = ? WHERE id = ?"
            );
            return $stmt->execute([$description, $file_link, $id]);
        }
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM submissions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
