<?php
require_once __DIR__ . '/../config/database.php';


function get_products($filters = []) {
    $where = [];
    if (!isset($filters['admin']) || !$filters['admin']) {
        $where[] = "p.status = 'published'";
    }

    if (isset($filters['category']) && !empty($filters['category'])) {
        $categories = explode(',', $filters['category']);
        $category_conditions = [];
        foreach ($categories as $category) {
            $category = trim(escape($category));
            $category_conditions[] = "c.category_slug = '$category'";
        }
        if (!empty($category_conditions)) {
            $where[] = "(" . implode(' OR ', $category_conditions) . ")";
        }
    }

    if (isset($filters['brand']) && !empty($filters['brand'])) {
        $brands = explode(',', $filters['brand']);
        $brand_conditions = [];
        foreach ($brands as $brand) {
            $brand = trim(escape($brand));
            $brand_conditions[] = "b.brand_slug = '$brand' OR LOWER(b.brand_name) = LOWER('$brand')";
        }
        if (!empty($brand_conditions)) {
            $where[] = "(" . implode(' OR ', $brand_conditions) . ")";
        }
    }

    if (isset($filters['type']) && !empty($filters['type'])) {
        $types = explode(',', $filters['type']);
        $type_conditions = [];
        foreach ($types as $type) {
            $type = trim($type);
            if ($type === 'featured') {
                $type_conditions[] = "p.is_featured = 1";
            } elseif ($type === 'new') {
                $type_conditions[] = "p.is_new = 1";
            } elseif ($type === 'sale') {
                $type_conditions[] = "p.is_on_sale = 1";
            }
        }
        if (!empty($type_conditions)) {
            $where[] = "(" . implode(' OR ', $type_conditions) . ")";
        }
    }

    if (isset($filters['rating']) && !empty($filters['rating'])) {
        $ratings = explode(',', $filters['rating']);
        $rating_conditions = [];
        foreach ($ratings as $rating) {
            $rating = (int)trim($rating);
            $rating_conditions[] = "p.rating >= $rating";
        }
        if (!empty($rating_conditions)) {
            $where[] = "(" . implode(' OR ', $rating_conditions) . ")";
        }
    }

    if (isset($filters['price']) && !empty($filters['price'])) {
        $price_range = $filters['price'];
        if ($price_range === '0-50') {
            $where[] = "p.price BETWEEN 0 AND 50";
        } elseif ($price_range === '50-100') {
            $where[] = "p.price BETWEEN 50 AND 100";
        } elseif ($price_range === '100-200') {
            $where[] = "p.price BETWEEN 100 AND 200";
        } elseif ($price_range === '200+') {
            $where[] = "p.price >= 200";
        }
    }

    if (isset($filters['price_min']) && !empty($filters['price_min'])) {
        $price_min = (float)$filters['price_min'];
        $where[] = "p.price >= $price_min";
    }

    if (isset($filters['price_max']) && !empty($filters['price_max'])) {
        $price_max = (float)$filters['price_max'];
        $where[] = "p.price <= $price_max";
    }

    if (isset($filters['search']) && !empty($filters['search'])) {
        $search = escape($filters['search']);
        $where[] = "(p.product_name LIKE '%$search%'
                    OR p.description LIKE '%$search%'
                    OR p.full_description LIKE '%$search%'
                    OR p.sku LIKE '%$search%'
                    OR c.category_name LIKE '%$search%'
                    OR b.brand_name LIKE '%$search%')";
    }

    if (isset($filters['featured']) && $filters['featured']) {
        $where[] = "p.is_featured = 1";
    }

    if (isset($filters['new']) && $filters['new']) {
        $where[] = "p.is_new = 1";
    }

    if (isset($filters['sale']) && $filters['sale']) {
        $where[] = "p.is_on_sale = 1";
    }

    if (isset($filters['stock']) && !empty($filters['stock'])) {
        $stock_options = explode(',', $filters['stock']);
        $stock_conditions = [];
        foreach ($stock_options as $stock_option) {
            $stock_option = trim($stock_option);
            if ($stock_option === 'in-stock') {
                $stock_conditions[] = "p.stock_quantity > 10";
            } elseif ($stock_option === 'low-stock') {
                $stock_conditions[] = "(p.stock_quantity > 0 AND p.stock_quantity <= 10)";
            }
        }
        if (!empty($stock_conditions)) {
            $where[] = "(" . implode(' OR ', $stock_conditions) . ")";
        }
    }

    $where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    $order_by = "p.created_at DESC";
    if (isset($filters['sort'])) {
        switch ($filters['sort']) {
            case 'price-low':
                $order_by = "p.price ASC";
                break;
            case 'price-high':
                $order_by = "p.price DESC";
                break;
            case 'name-asc':
                $order_by = "p.product_name ASC";
                break;
            case 'name-desc':
                $order_by = "p.product_name DESC";
                break;
            case 'oldest':
                $order_by = "p.created_at ASC";
                break;
        }
    }

    $limit = "";
    if (isset($filters['limit'])) {
        $limit = "LIMIT " . (int)$filters['limit'];
    }

    $sql = "SELECT p.*, c.category_name, c.category_slug, b.brand_name, b.brand_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN brands b ON p.brand_id = b.brand_id
            $where_sql
            ORDER BY $order_by
            $limit";

    error_log("=== GET_PRODUCTS() DEBUG ===");
    error_log("SQL Query: " . $sql);
    error_log("Filters: " . print_r($filters, true));

    $result = query($sql);
    $products = fetch_all($result);

    error_log("Products returned: " . count($products));

    return $products;
}


function get_product($identifier) {
    if (is_numeric($identifier)) {
        $sql = "SELECT p.*, c.category_name, c.category_slug, b.brand_name, b.brand_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN brands b ON p.brand_id = b.brand_id
                WHERE p.product_id = " . (int)$identifier;
    } else {
        $slug = escape($identifier);
        $sql = "SELECT p.*, c.category_name, c.category_slug, b.brand_name, b.brand_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN brands b ON p.brand_id = b.brand_id
                WHERE p.slug = '$slug'";
    }

    $result = query($sql);
    return fetch_row($result);
}


// Get product images
function get_product_images($product_id) {
    $product_id = (int)$product_id;
    $sql = "SELECT * FROM product_images WHERE product_id = $product_id ORDER BY image_order ASC";
    $result = query($sql);
    return fetch_all($result);
}


// Get product variants
function get_product_variants($product_id, $type = null) {
    $product_id = (int)$product_id;
    $where = "product_id = $product_id";

    if ($type) {
        $type = escape($type);
        $where .= " AND variant_type = '$type'";
    }

    $sql = "SELECT * FROM product_variants WHERE $where";
    $result = query($sql);
    return fetch_all($result);
}


// Get product specifications
function get_product_specs($product_id) {
    $product_id = (int)$product_id;
    $sql = "SELECT * FROM product_specifications WHERE product_id = $product_id";
    $result = query($sql);
    return fetch_all($result);
}


// Get product reviews
function get_product_reviews($product_id, $limit = null) {
    $product_id = (int)$product_id;
    $limit_sql = $limit ? "LIMIT " . (int)$limit : "";
    $sql = "SELECT * FROM reviews WHERE product_id = $product_id ORDER BY created_at DESC $limit_sql";
    $result = query($sql);
    return fetch_all($result);
}


// Get related products
function get_related_products($product_id, $category_id, $limit = 3) {
    $product_id = (int)$product_id;
    $category_id = (int)$category_id;
    $limit = (int)$limit;

    $sql = "SELECT p.*, c.category_name, b.brand_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN brands b ON p.brand_id = b.brand_id
            WHERE p.product_id != $product_id
            AND p.category_id = $category_id
            AND p.status = 'published'
            ORDER BY RAND()
            LIMIT $limit";

    $result = query($sql);
    return fetch_all($result);
}


// Get all categories
function get_categories() {
    $sql = "SELECT * FROM categories ORDER BY category_name ASC";
    $result = query($sql);
    return fetch_all($result);
}


// Get all brands
function get_brands() {
    $sql = "SELECT * FROM brands ORDER BY brand_name ASC";
    $result = query($sql);
    return fetch_all($result);
}

// Admin: Create new product
function add_product($data) {
    $name = escape($data['product_name']);
    $slug = generate_slug($data['product_name']);
    $description = escape($data['description']);
    $full_description = escape($data['full_description']);
    $category_id = (int)$data['category_id'];
    $brand_id = (int)$data['brand_id'];
    $price = (float)$data['price'];
    $compare_price = !empty($data['compare_price']) ? (float)$data['compare_price'] : 'NULL';
    $sku = escape($data['sku']);
    $stock = (int)$data['stock_quantity'];
    $low_stock_alert = (int)$data['low_stock_alert'];
    $main_image = escape($data['main_image']);
    $is_featured = isset($data['is_featured']) ? 1 : 0;
    $is_new = isset($data['is_new']) ? 1 : 0;
    $is_on_sale = isset($data['is_on_sale']) ? 1 : 0;
    $status = escape($data['status']);

    $sql = "INSERT INTO products (product_name, slug, description, full_description, category_id, brand_id,
            price, compare_price, sku, stock_quantity, low_stock_alert, main_image, is_featured, is_new,
            is_on_sale, status)
            VALUES ('$name', '$slug', '$description', '$full_description', $category_id, $brand_id,
            $price, $compare_price, '$sku', $stock, $low_stock_alert, '$main_image', $is_featured, $is_new,
            $is_on_sale, '$status')";

    if (query($sql)) {
        return last_id();
    }
    return false;
}

// Admin: Update existing product
function update_product($product_id, $data) {
    $product_id = (int)$product_id;
    $name = escape($data['product_name']);
    $slug = generate_slug($data['product_name']);
    $description = escape($data['description']);
    $full_description = escape($data['full_description']);
    $category_id = (int)$data['category_id'];
    $brand_id = (int)$data['brand_id'];
    $price = (float)$data['price'];
    $compare_price = !empty($data['compare_price']) ? (float)$data['compare_price'] : 'NULL';
    $sku = escape($data['sku']);
    $stock = (int)$data['stock_quantity'];
    $low_stock_alert = (int)$data['low_stock_alert'];
    $main_image = escape($data['main_image']);
    $is_featured = isset($data['is_featured']) ? 1 : 0;
    $is_new = isset($data['is_new']) ? 1 : 0;
    $is_on_sale = isset($data['is_on_sale']) ? 1 : 0;
    $status = escape($data['status']);

    $sql = "UPDATE products SET
            product_name = '$name',
            slug = '$slug',
            description = '$description',
            full_description = '$full_description',
            category_id = $category_id,
            brand_id = $brand_id,
            price = $price,
            compare_price = $compare_price,
            sku = '$sku',
            stock_quantity = $stock,
            low_stock_alert = $low_stock_alert,
            main_image = '$main_image',
            is_featured = $is_featured,
            is_new = $is_new,
            is_on_sale = $is_on_sale,
            status = '$status'
            WHERE product_id = $product_id";

    return query($sql);
}

// Admin: Delete product
function delete_product($product_id) {
    $product_id = (int)$product_id;
    $sql = "DELETE FROM products WHERE product_id = $product_id";
    return query($sql);
}

// Admin: Fetch dashboard stats
function get_dashboard_stats() {
    $stats = [];

    // Total products
    $result = query("SELECT COUNT(*) as count FROM products WHERE status = 'published'");
    $row = fetch_row($result);
    $stats['total_products'] = $row['count'];

    // Low stock items
    $result = query("SELECT COUNT(*) as count FROM products WHERE stock_quantity > 0 AND stock_quantity <= low_stock_alert");
    $row = fetch_row($result);
    $stats['low_stock'] = $row['count'];

    // Total orders
    $result = query("SELECT COUNT(*) as count FROM orders");
    $row = fetch_row($result);
    $stats['total_orders'] = $row['count'];

    // Monthly revenue
    $result = query("SELECT SUM(total) as revenue FROM orders WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
    $row = fetch_row($result);
    $stats['monthly_revenue'] = $row['revenue'] ? $row['revenue'] : 0;

    return $stats;
}
?>
