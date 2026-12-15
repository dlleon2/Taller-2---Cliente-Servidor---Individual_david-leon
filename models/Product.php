<?php

/**
 * Modelo de Producto
 *
 * Capa de acceso a datos de los productos que vende el gimnasio
 * (suplementos, bebidas, ropa, accesorios) y su inventario.
 * Se ejecuta en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class Product
{
    public const CATEGORIES = ['supplement' => 'Suplemento', 'drink' => 'Bebida', 'clothing' => 'Ropa',
        'accessory' => 'Accesorio', 'other' => 'Otro'];

    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(?string $category = null): array
    {
        $sql = "SELECT *, (stock <= min_stock) AS low_stock FROM products";
        $params = [];
        if ($category !== null) {
            $sql .= " WHERE category = :category";
            $params['category'] = $category;
        }
        $stmt = $this->db->prepare($sql . " ORDER BY name");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, category, price, stock, min_stock, description)
             VALUES (:name, :category, :price, :stock, :min_stock, :description)"
        );
        $stmt->execute($this->params($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET name = :name, category = :category, price = :price, stock = :stock,
                    min_stock = :min_stock, description = :description
             WHERE id = :id"
        );
        return $stmt->execute(array_merge($this->params($data), ['id' => $id]));
    }

    /**
     * Ajusta el stock (entrada positiva o salida negativa) de forma atómica.
     * Devuelve false si la salida dejaría el stock negativo.
     */
    public function adjustStock(int $id, int $quantity): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET stock = stock + :quantity WHERE id = :id AND stock + :quantity2 >= 0"
        );
        $stmt->execute(['id' => $id, 'quantity' => $quantity, 'quantity2' => $quantity]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products WHERE LOWER(name) = LOWER(:name) AND id <> :exclude_id"
        );
        $stmt->execute(['name' => $name, 'exclude_id' => $excludeId ?? 0]);
        return $stmt->fetchColumn() > 0;
    }

    private function params(array $data): array
    {
        return [
            'name' => trim($data['name']),
            'category' => $data['category'],
            'price' => $data['price'],
            'stock' => (int) $data['stock'],
            'min_stock' => (int) $data['min_stock'],
            'description' => trim($data['description'] ?? '') ?: null,
        ];
    }
}
