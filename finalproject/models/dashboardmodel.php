<?php

class DashboardModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function monthlySales() {
        $sql = "SELECT DATE_FORMAT(o.fld_order_date, '%Y-%m') AS month,
                       COUNT(DISTINCT o.fld_order_num) AS orders_count,
                       COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units_sold
                FROM tbl_orders_a223717 o
                LEFT JOIN tbl_orders_details_a223717 d
                    ON o.fld_order_num = d.fld_order_num
                GROUP BY DATE_FORMAT(o.fld_order_date, '%Y-%m')
                ORDER BY month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function bestSellingProducts() {
        $sql = "SELECT d.fld_product_num AS product_id,
                       COALESCE(p.fld_product_name, d.fld_product_num) AS product_name,
                       SUM(d.fld_order_detail_quantity) AS units_sold
                FROM tbl_orders_details_a223717 d
                INNER JOIN tbl_orders_a223717 o ON o.fld_order_num = d.fld_order_num
                LEFT JOIN tbl_products_a223717 p ON p.fld_product_num = d.fld_product_num
                GROUP BY d.fld_product_num, p.fld_product_name
                ORDER BY units_sold DESC, product_id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
