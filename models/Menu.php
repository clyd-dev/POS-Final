<?php
class Menu extends Model {

    /**
     * Columns used by the application. `image_data` (the uploaded blob) is
     * deliberately excluded from list queries; only a boolean flag is selected
     * so pages stay fast and rows stay small.
     */
    private function columns($alias = '') {
        $prefix = $alias === '' ? '' : $alias . '.';

        return $prefix . "menu_id, {$prefix}name, {$prefix}category, {$prefix}description, "
            . "{$prefix}price, {$prefix}stock, {$prefix}image, {$prefix}status, "
            . "{$prefix}created_at, {$prefix}updated_at, "
            . "CASE WHEN {$prefix}image_data IS NULL THEN 0 ELSE 1 END AS has_image";
    }

    public function getAll($category = null, $search = null) {
        $sql = "SELECT " . $this->columns() . " FROM menu_items WHERE 1=1";

        if ($category) {
            $category = $this->escape($category);
            $sql .= " AND category = '$category'";
        }

        if ($search) {
            $search = $this->escape($search);
            $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
        }

        $sql .= " ORDER BY created_at DESC";

        $result = $this->query($sql);
        return $this->fetchAll($result);
    }

    public function getAvailable($category = null) {
        $sql = "SELECT " . $this->columns()
            . " FROM menu_items WHERE status = 'Available' AND stock > 0";

        if ($category) {
            $category = $this->escape($category);
            $sql .= " AND category = '$category'";
        }

        $sql .= " ORDER BY name ASC";

        $result = $this->query($sql);
        return $this->fetchAll($result);
    }

    public function getById($id) {
        $id = (int)$id;
        $sql = "SELECT " . $this->columns() . " FROM menu_items WHERE menu_id = $id LIMIT 1";
        $result = $this->query($sql);
        return $this->fetch($result);
    }

    /**
     * Store an uploaded image directly in the database.
     */
    public function saveImage($id, $mime, $data) {
        $id = (int)$id;

        $sql = $this->conn->prepare(
            "UPDATE menu_items SET image_data = ?, image_mime = ? WHERE menu_id = ?"
        );
        $sql->bind_param("ssi", $data, $mime, $id);

        return $sql->execute();
    }

    /**
     * Fetch the stored image blob, or null when the item has no image.
     */
    public function getImage($id) {
        $id = (int)$id;

        $sql = $this->conn->prepare(
            "SELECT image_mime, image_data FROM menu_items WHERE menu_id = ? AND image_data IS NOT NULL LIMIT 1"
        );
        $sql->bind_param("i", $id);
        $sql->execute();

        $result = $sql->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        if (!$row || $row['image_data'] === null) {
            return null;
        }

        return [
            'mime' => $row['image_mime'] ?: 'application/octet-stream',
            'data' => $row['image_data'],
        ];
    }

    public function create($data) {
        $name = $this->escape($data['name']);
        $category = $this->escape($data['category']);
        $description = $this->escape($data['description']);
        $price = (float)$data['price'];
        $stock = (int)$data['stock'];
        $image = isset($data['image']) ? $this->escape($data['image']) : '';

        $check = $this->conn->prepare("SELECT * FROM menu_items WHERE name = ? AND description = ? LIMIT 1");
        $check->bind_param("ss", $name, $description);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Menu item already exists!');</script>";
            return false;
        }

        $sql = $this->conn->prepare("INSERT INTO menu_items (name, category, description, price, stock, image) 
                VALUES (?, ?, ?, ?, ?, ?)");
        $sql->bind_param("sssdis", $name, $category, $description, $price, $stock, $image);
        $sql->execute();

        return $this->lastInsertId();
    }

    public function update($id, $data) {
        $id = (int)$id;
        $name = $this->escape($data['name']);
        $category = $this->escape($data['category']);
        $description = $this->escape($data['description']);
        $price = (float)$data['price'];
        $stock = (int)$data['stock'];
        $status = $this->escape($data['status']);
        $image = isset($data['image']) ? $this->escape($data['image']) : '';

        $sql = "UPDATE menu_items SET 
                name = '$name',
                category = '$category',
                description = '$description',
                price = $price,
                stock = $stock,
                status = '$status',
                image = '$image'
                WHERE menu_id = $id";

        return $this->query($sql);
    }

    public function delete($id) {
        $check_del = $this->conn->prepare("SELECT COUNT(*) FROM order_items WHERE menu_id = ?");
        $check_del->bind_param("i", $id);
        $check_del->execute();
        $check_del->bind_result($count);
        $check_del->fetch();
        $check_del->close();

        if ($count > 0) {
            return false;
        } else {
            $id = (int)$id;
            $sql = $this->conn->prepare("DELETE FROM menu_items WHERE menu_id = ?");
            $sql->bind_param("i", $id);
            return $sql->execute();
        }
    }

    public function updateStock($id, $quantity, $operation = 'decrease') {
        $id = (int)$id;
        $quantity = (int)$quantity;

        if ($operation === 'decrease') {
            $sql = "UPDATE menu_items SET stock = stock - $quantity WHERE menu_id = $id AND stock >= $quantity";
        } else {
            $sql = "UPDATE menu_items SET stock = stock + $quantity WHERE menu_id = $id";
        }

        return $this->query($sql);
    }

    public function getLowStock($threshold = 10) {
        $threshold = (int)$threshold;
        $sql = "SELECT " . $this->columns()
            . " FROM menu_items WHERE stock <= $threshold AND status = 'Available' ORDER BY stock ASC";
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }

    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM menu_items ORDER BY category ASC";
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }
}
