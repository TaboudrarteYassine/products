<?php



class Sale
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ----------------------------------------------------------
    // Get all sales for a given month with product details
    // ----------------------------------------------------------
    public function getAllByMonth(int $year, int $month): array
    {
        $sql = 'SELECT s.id, s.product_id, s.quantity, s.sold_at,
                       p.name, p.image, p.wholesale_price, p.selling_price, p.profit,
                       (p.profit * s.quantity) AS total_profit
                FROM sales s
                JOIN products p ON s.product_id = p.id
                WHERE YEAR(s.sold_at) = :year AND MONTH(s.sold_at) = :month
                ORDER BY s.sold_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':year',  $year,  PDO::PARAM_INT);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ----------------------------------------------------------
    // Get total profit for a given month
    // ----------------------------------------------------------
    public function getMonthlyTotal(int $year, int $month): float
    {
        $sql = 'SELECT COALESCE(SUM(p.profit * s.quantity), 0)
                FROM sales s
                JOIN products p ON s.product_id = p.id
                WHERE YEAR(s.sold_at) = :year AND MONTH(s.sold_at) = :month';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':year',  $year,  PDO::PARAM_INT);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    // ----------------------------------------------------------
    // Record a sale
    // ----------------------------------------------------------
    public function create(int $productId, int $quantity): int
    {
        $stmt = $this->db->prepare('INSERT INTO sales (product_id, quantity) VALUES (:product_id, :quantity)');
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':quantity',   $quantity,   PDO::PARAM_INT);
        $stmt->execute();
        return (int) $this->db->lastInsertId();
    }

    // ----------------------------------------------------------
    // Delete a sale record
    // ----------------------------------------------------------
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM sales WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ----------------------------------------------------------
    // Get a single sale by ID
    // ----------------------------------------------------------
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM sales WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ----------------------------------------------------------
    // Monthly profit trend (last N months)
    // ----------------------------------------------------------
    public function getMonthlyProfitTrend(int $months = 12): array
    {
        $start = new DateTime("-{$months} months + 1 month");
        $start->modify('first day of this month')->setTime(0, 0, 0);
        $end   = new DateTime();

        $sql = 'SELECT
                    YEAR(s.sold_at)  AS yr,
                    MONTH(s.sold_at) AS mo,
                    COALESCE(SUM(p.profit * s.quantity), 0) AS total
                FROM sales s
                JOIN products p ON s.product_id = p.id
                WHERE s.sold_at >= :start AND s.sold_at <= :end
                GROUP BY yr, mo
                ORDER BY yr, mo';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':start', $start->format('Y-m-d'));
        $stmt->bindValue(':end',   $end->format('Y-m-d 23:59:59'));
        $stmt->execute();
        $rows = $stmt->fetchAll();

        // Map results by year+month key
        $mapped = [];
        foreach ($rows as $row) {
            $mapped["{$row['yr']}-{$row['mo']}"] = (float) $row['total'];
        }

        // Build full series (including months with zero sales)
        $data = [];
        $cursor = clone $start;
        while ($cursor <= $end) {
            $yr  = (int) $cursor->format('Y');
            $mo  = (int) $cursor->format('m');
            $key = "{$yr}-{$mo}";
            $data[] = [
                'year'  => $yr,
                'month' => $mo,
                'label' => $cursor->format('M Y'),
                'total' => $mapped[$key] ?? 0,
            ];
            $cursor->modify('+1 month');
        }
        return $data;
    }

    // ----------------------------------------------------------
    // Total items (quantity) sold this month
    // ----------------------------------------------------------
    public function getTotalItemsSoldThisMonth(): int
    {
        $year  = (int) date('Y');
        $month = (int) date('m');
        $sql = 'SELECT COALESCE(SUM(s.quantity), 0)
                FROM sales s
                WHERE YEAR(s.sold_at) = :year AND MONTH(s.sold_at) = :month';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':year',  $year,  PDO::PARAM_INT);
        $stmt->bindValue(':month', $month, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // ----------------------------------------------------------
    // Top products by total profit
    // ----------------------------------------------------------
    public function getTopProducts(int $limit = 5): array
    {
        $sql = 'SELECT p.id, p.name, p.image, p.profit AS unit_profit,
                       SUM(s.quantity) AS total_qty,
                       SUM(p.profit * s.quantity) AS total_profit
                FROM sales s
                JOIN products p ON s.product_id = p.id
                GROUP BY p.id
                ORDER BY total_profit DESC
                LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ----------------------------------------------------------
    // Best month ever (highest profit)
    // ----------------------------------------------------------
    public function getBestMonth(): ?array
    {
        $sql = 'SELECT YEAR(s.sold_at) AS yr, MONTH(s.sold_at) AS mo,
                       SUM(p.profit * s.quantity) AS total
                FROM sales s
                JOIN products p ON s.product_id = p.id
                GROUP BY yr, mo
                ORDER BY total DESC
                LIMIT 1';
        $stmt = $this->db->query($sql);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
