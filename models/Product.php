<?php



class Product
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ----------------------------------------------------------
    // Get all products with pagination and search
    // ----------------------------------------------------------
    public function getAll(int $page = 1, int $perPage = 8, string $search = ''): array
    {
        $offset  = ($page - 1) * $perPage;
        $where   = '';
        $params  = [];

        if ($search !== '') {
            $where        = 'WHERE name LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }

        // Count total
        $countSql = "SELECT COUNT(*) FROM products $where";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Fetch page
        $sql = "SELECT * FROM products $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
        $stmt->execute();

        return [
            'products' => $stmt->fetchAll(),
            'total'    => $total,
            'pages'    => (int) ceil($total / $perPage),
            'page'     => $page,
        ];
    }

    // ----------------------------------------------------------
    // Get a single product by ID
    // ----------------------------------------------------------
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
        return $product ?: null;
    }

    // ----------------------------------------------------------
    // Create a new product
    // ----------------------------------------------------------
    public function create(array $data): int
    {
        $sql = 'INSERT INTO products (image, name, wholesale_price, selling_price, profit)
                VALUES (:image, :name, :wholesale_price, :selling_price, :profit)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':image',           $data['image']);
        $stmt->bindValue(':name',            $data['name']);
        $stmt->bindValue(':wholesale_price', $data['wholesale_price']);
        $stmt->bindValue(':selling_price',   $data['selling_price']);
        $stmt->bindValue(':profit',          $data['profit']);
        $stmt->execute();
        return (int) $this->db->lastInsertId();
    }

    // ----------------------------------------------------------
    // Update an existing product
    // ----------------------------------------------------------
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET image           = :image,
                    name            = :name,
                    wholesale_price = :wholesale_price,
                    selling_price   = :selling_price,
                    profit          = :profit
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':image',           $data['image']);
        $stmt->bindValue(':name',            $data['name']);
        $stmt->bindValue(':wholesale_price', $data['wholesale_price']);
        $stmt->bindValue(':selling_price',   $data['selling_price']);
        $stmt->bindValue(':profit',          $data['profit']);
        $stmt->bindValue(':id',              $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ----------------------------------------------------------
    // Delete a product by ID
    // ----------------------------------------------------------
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ----------------------------------------------------------
    // Dashboard statistics
    // ----------------------------------------------------------
    public function getStats(): array
    {
        $sql = 'SELECT
                    COUNT(*)               AS total_products,
                    COALESCE(SUM(selling_price),   0) AS total_selling,
                    COALESCE(SUM(wholesale_price), 0) AS total_wholesale,
                    COALESCE(SUM(profit),          0) AS total_profit
                FROM products';
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
