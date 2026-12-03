<?php
class Listing
{
    private $db;
    private $pdo;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();
    }

    /**
     * Récupérer toutes les entreprises
     */
    public function getAll($limit = 20, $offset = 0, $status = 'active')
    {
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.status = :status 
                ORDER BY l.is_featured DESC, l.created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les entreprises en vedette
     */
    public function getFeatured($limit = 6)
    {
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.status = 'active' AND l.is_featured = TRUE 
                ORDER BY l.created_at DESC 
                LIMIT :limit";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les entreprises par catégorie
     */
    public function getByCategory($category_id, $limit = 20, $offset = 0)
    {
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.category_id = :category_id AND l.status = 'active' 
                ORDER BY l.is_featured DESC, l.created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':category_id', $category_id);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer une entreprise par son slug
     */
    public function getBySlug($slug)
    {
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.slug = :slug AND l.status = 'active'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    /**
     * Récupérer une entreprise par son ID
     */
    public function getById($id)
    {
        $sql = "SELECT l.*, c.name as category_name 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Récupérer les entreprises d'un utilisateur
     */
    public function getByUser($user_id)
    {
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.created_by = :user_id 
                ORDER BY l.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function slugExists($slug)
    {
        $sql = "SELECT COUNT(*) as count FROM listings WHERE slug = :slug";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function slugExistsForOther($slug, $id)
    {
        $sql = "SELECT COUNT(*) as count FROM listings WHERE slug = :slug AND id != :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug, ':id' => $id]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Créer une nouvelle entreprise
     */
    public function create($data)
    {
        $slug = $data['slug'];
        $original_slug = $slug;
        $counter = 1;

        while ($this->slugExists($slug)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        $data['slug'] = $slug;

        $sql = "INSERT INTO listings (
                    name, slug, description, long_description, website_url, 
                    email, phone, whatsapp, address, city, province, region, 
                    category_id, logo, featured_image, status, is_featured, 
                    is_verified, social_facebook, social_twitter, social_instagram, 
                    social_linkedin, social_youtube, opening_hours, created_by
                ) VALUES (
                    :name, :slug, :description, :long_description, :website_url,
                    :email, :phone, :whatsapp, :address, :city, :province, :region,
                    :category_id, :logo, :featured_image, :status, :is_featured,
                    :is_verified, :social_facebook, :social_twitter, :social_instagram,
                    :social_linkedin, :social_youtube, :opening_hours, :created_by
                )";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Mettre à jour une entreprise
     */
    public function update($id, $data)
    {
        $slug = $data['slug'];
        $original_slug = $slug;
        $counter = 1;

        while ($this->slugExistsForOther($slug, $id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        $data['slug'] = $slug;

        $sql = "UPDATE listings SET 
                    name = :name, slug = :slug, description = :description, 
                    long_description = :long_description, website_url = :website_url,
                    email = :email, phone = :phone, whatsapp = :whatsapp,
                    address = :address, city = :city, province = :province, region = :region,
                    category_id = :category_id, logo = :logo, featured_image = :featured_image,
                    status = :status, is_featured = :is_featured, is_verified = :is_verified,
                    social_facebook = :social_facebook, social_twitter = :social_twitter,
                    social_instagram = :social_instagram, social_linkedin = :social_linkedin,
                    social_youtube = :social_youtube, opening_hours = :opening_hours
                WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Supprimer une entreprise
     */
    public function delete($id)
    {
        $sql = "DELETE FROM listings WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Incrémenter le nombre de vues d'une entreprise
     */
    public function incrementViews($id)
    {
        $sql = "UPDATE listings SET views = views + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Compter le nombre total d'entreprises
     */
    public function count($status = 'active')
    {
        $sql = "SELECT COUNT(*) as total FROM listings WHERE status = :status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':status' => $status]);
        return $stmt->fetch()['total'];
    }

    /**
     * Compter le nombre d'entreprises dans une catégorie spécifique
     */
    public function countByCategory($category_id)
    {
        $sql = "SELECT COUNT(*) as total FROM listings WHERE category_id = :category_id AND status = 'active'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':category_id' => $category_id]);
        return $stmt->fetch()['total'];
    }

    /**
     * Rechercher des entreprises par nom, description, adresse ou ville
     */
    public function search($query, $limit = 20, $offset = 0)
    {
        $search = '%' . $query . '%';
        $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                WHERE l.status = 'active' 
                AND (l.name LIKE :search OR l.description LIKE :search OR l.address LIKE :search OR l.city LIKE :search)
                ORDER BY l.is_featured DESC, l.created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':search', $search);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Compter le nombre de résultats de recherche
     */
    public function countSearch($query)
    {
        $search = '%' . $query . '%';
        $sql = "SELECT COUNT(*) as total FROM listings 
                WHERE status = 'active' 
                AND (name LIKE :search OR description LIKE :search OR address LIKE :search OR city LIKE :search)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':search' => $search]);
        return $stmt->fetch()['total'];
    }

    /**
     * Vérifier si une entreprise avec le même nom existe déjà
     */
    public function existsByName($name, $exclude_id = null)
    {
        $sql = "SELECT id, slug FROM listings WHERE LOWER(name) = LOWER(:name)";
        $params = [':name' => $name];

        if ($exclude_id !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $exclude_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Vérifier si une entreprise avec le même nom existe déjà (Admin)
     */
    public function existsByNameForOther($name, $id)
    {
        $sql = "SELECT id, slug FROM listings WHERE LOWER(name) = LOWER(:name) AND id != :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':name' => $name, ':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Vérifier si une entreprise avec le même slug existe déjà
     */
    public function existsBySlug($slug, $exclude_id = null)
    {
        $sql = "SELECT id, slug FROM listings WHERE slug = :slug";
        $params = [':slug' => $slug];

        if ($exclude_id !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $exclude_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Incrémenter les vues UNIQUEMENT si l'appareil n'a pas déjà vu la page
     */
    public function incrementViewsIfNew($id)
    {
        $cookie_name = 'viewed_listing_' . $id;

        // Si le cookie existe déjà, ne pas incrémenter
        if (isset($_COOKIE[$cookie_name])) {
            return false;
        }

        // Sinon, incrémenter
        $sql = "UPDATE listings SET views = views + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Poser un cookie pour 24h (86400 secondes)
        setcookie($cookie_name, '1', time() + 86400, '/');

        return true;
    }
}
