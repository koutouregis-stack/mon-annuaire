<?php
class Category
{
    private $db;
    private $pdo;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();
    }

    public function getMainCategories($limit = null)
    {
        $sql = "SELECT * FROM categories WHERE parent_id = 0 AND is_active = TRUE ORDER BY sort_order, name";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id AND is_active = TRUE";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug)
    {
        $sql = "SELECT * FROM categories WHERE slug = :slug AND is_active = TRUE";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function getSubCategories($parent_id)
    {
        $sql = "SELECT * FROM categories WHERE parent_id = :parent_id AND is_active = TRUE ORDER BY name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':parent_id' => $parent_id]);
        return $stmt->fetchAll();
    }

    public function countListings($category_id, $status = null)
    {
        $sql = "SELECT COUNT(*) as total FROM listings WHERE category_id = :category_id";
        $params = [':category_id' => $category_id];

        if ($status !== null) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }

    public function create($data)
    {
        $sql = "INSERT INTO categories (name, slug, parent_id, description, icon, sort_order) 
                VALUES (:name, :slug, :parent_id, :description, :icon, :sort_order)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE categories SET 
                    name = :name, slug = :slug, parent_id = :parent_id,
                    description = :description, icon = :icon, sort_order = :sort_order
                WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
