<?php
require_once __DIR__ . '/../config/database.php';

class Challenge
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create($title, $description, $category, $deadline, $image, $user_id)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO challenges (title, description, category, deadline, image, user_id) VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$title, $description, $category, $deadline, $image, $user_id]);
    }

    public function findById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, u.username FROM challenges c JOIN users u ON c.user_id = u.id WHERE c.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findAll($orderBy = 'created_at', $order = 'DESC')
    {
        $allowed = ['created_at', 'deadline', 'title'];
        $orderBy = in_array($orderBy, $allowed) ? $orderBy : 'created_at';
        $order = $order === 'ASC' ? 'ASC' : 'DESC';

        $stmt = $this->pdo->query(
            "SELECT c.*, u.username,
                    (SELECT COUNT(*) FROM submissions s WHERE s.challenge_id = c.id) as submission_count
             FROM challenges c
             JOIN users u ON c.user_id = u.id
             ORDER BY c.{$orderBy} {$order}"
        );
        return $stmt->fetchAll();
    }

    public function findByUser($user_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, (SELECT COUNT(*) FROM submissions s WHERE s.challenge_id = c.id) as submission_count
             FROM challenges c WHERE c.user_id = ? ORDER BY c.created_at DESC"
        );
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function search($keyword = '', $category = '', $sort = 'date')
    {
        $sql = "SELECT c.*, u.username,
                       (SELECT COUNT(*) FROM submissions s WHERE s.challenge_id = c.id) as submission_count
                FROM challenges c
                JOIN users u ON c.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (!empty($category)) {
            $sql .= " AND c.category = ?";
            $params[] = $category;
        }

        if ($sort === 'popularity') {
            $sql .= " ORDER BY submission_count DESC";
        }
        else {
            $sql .= " ORDER BY c.created_at DESC";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getCategories()
    {
        $stmt = $this->pdo->query("SELECT DISTINCT category FROM challenges ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function update($id, $title, $description, $category, $deadline, $image = null)
    {
        if ($image) {
            $stmt = $this->pdo->prepare(
                "UPDATE challenges SET title = ?, description = ?, category = ?, deadline = ?, image = ? WHERE id = ?"
            );
            return $stmt->execute([$title, $description, $category, $deadline, $image, $id]);
        }
        else {
            $stmt = $this->pdo->prepare(
                "UPDATE challenges SET title = ?, description = ?, category = ?, deadline = ? WHERE id = ?"
            );
            return $stmt->execute([$title, $description, $category, $deadline, $id]);
        }
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM challenges WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
