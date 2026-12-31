<?php

class ProductModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_products_a223717 ORDER BY fld_product_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_products_a223717
                (fld_product_num, fld_product_name, fld_product_type, fld_product_size,
                 fld_product_colour, fld_product_material, fld_product_weight_capacity,
                 fld_product_price, fld_product_quantity, fld_product_image)
                VALUES
                (:product_num, :product_name, :product_type, :product_size,
                 :product_colour, :product_material, :product_weight_capacity,
                 :product_price, :product_quantity, :product_image)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':product_num',             $data['product_num'],             PDO::PARAM_STR);
        $stmt->bindValue(':product_name',            $data['product_name'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_type',            $data['product_type'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_size',            $data['product_size'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_colour',          $data['product_colour'],          PDO::PARAM_STR);
        $stmt->bindValue(':product_material',        $data['product_material'],        PDO::PARAM_STR);
        $stmt->bindValue(':product_weight_capacity', $data['product_weight_capacity']);
        $stmt->bindValue(':product_price',           $data['product_price']);
        $stmt->bindValue(':product_quantity',        $data['product_quantity'],        PDO::PARAM_INT);
        $stmt->bindValue(':product_image',           $data['product_image'] ?? '',     PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_products_a223717 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data) {
        $sql = "UPDATE tbl_products_a223717
                SET fld_product_num = :new_product_num,
                    fld_product_name = :product_name,
                    fld_product_type = :product_type,
                    fld_product_size = :product_size,
                    fld_product_colour = :product_colour,
                    fld_product_material = :product_material,
                    fld_product_weight_capacity = :product_weight_capacity,
                    fld_product_price = :product_price,
                    fld_product_quantity = :product_quantity,
                    fld_product_image = :product_image
                WHERE fld_product_num = :original_product_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_product_num',    $data['original_product_num'],    PDO::PARAM_STR);
        $stmt->bindValue(':new_product_num',         $data['product_num'],             PDO::PARAM_STR);
        $stmt->bindValue(':product_name',            $data['product_name'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_type',            $data['product_type'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_size',            $data['product_size'],            PDO::PARAM_STR);
        $stmt->bindValue(':product_colour',          $data['product_colour'],          PDO::PARAM_STR);
        $stmt->bindValue(':product_material',        $data['product_material'],        PDO::PARAM_STR);
        $stmt->bindValue(':product_weight_capacity', $data['product_weight_capacity']);
        $stmt->bindValue(':product_price',           $data['product_price']);
        $stmt->bindValue(':product_quantity',        $data['product_quantity'],        PDO::PARAM_INT);
        $stmt->bindValue(':product_image',           $data['product_image'] ?? '',     PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_products_a223717 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}

?>