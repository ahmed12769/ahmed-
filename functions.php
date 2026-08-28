<?php
/**
 * functions.php - Core Helper Functions for Product Management System
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define paths
define('BASE_PATH', dirname(__DIR__));
define('DATA_PATH', BASE_PATH . '/data');
define('PRODUCTS_FILE', DATA_PATH . '/products.json');
define('ORDERS_FILE', DATA_PATH . '/orders.json');
define('UPLOADS_PATH', BASE_PATH . '/assets/images/products');

// Ensure directories exist
if (!is_dir(DATA_PATH)) {
    mkdir(DATA_PATH, 0777, true);
}
if (!is_dir(UPLOADS_PATH)) {
    mkdir(UPLOADS_PATH, 0777, true);
}

// -------------------------------------------------------------
// Flash Messages Helpers
// -------------------------------------------------------------
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// -------------------------------------------------------------
// Data Handling Functions (Products)
// -------------------------------------------------------------
function get_products() {
    if (!file_exists(PRODUCTS_FILE)) {
        file_put_contents(PRODUCTS_FILE, json_encode([]));
        return [];
    }
    $content = file_get_contents(PRODUCTS_FILE);
    $products = json_decode($content, true);
    return is_array($products) ? $products : [];
}

function save_products(array $products) {
    return file_put_contents(
        PRODUCTS_FILE,
        json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

function get_product_by_id($id) {
    $products = get_products();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function generate_next_product_id() {
    $products = get_products();
    $max_id = 0;
    foreach ($products as $product) {
        if (isset($product['id']) && $product['id'] > $max_id) {
            $max_id = $product['id'];
        }
    }
    return $max_id + 1;
}

function handle_image_upload($file, $existing_image = '') {
    // If a file was uploaded
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $file_type = mime_content_type($file['tmp_name']);

        if (in_array($file_type, $allowed_types)) {
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
            $destination = UPLOADS_PATH . '/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                return 'assets/images/products/' . $filename;
            }
        }
    }
    return $existing_image;
}

// -------------------------------------------------------------
// Cart Functions
// -------------------------------------------------------------
function init_cart() {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function get_cart() {
    init_cart();
    return $_SESSION['cart'];
}

function get_cart_count() {
    init_cart();
    $count = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $count += (int)$qty;
    }
    return $count;
}

function add_to_cart($product_id, $qty = 1) {
    init_cart();
    $product = get_product_by_id($product_id);
    if (!$product) {
        return ['success' => false, 'message' => 'المنتج غير موجود!'];
    }

    $current_qty = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id] : 0;
    $new_qty = $current_qty + (int)$qty;

    if ($new_qty > $product['stock']) {
        return ['success' => false, 'message' => "الكمية المطلوبة تتجاوز المخزون المتوفر ({$product['stock']})!"];
    }

    if ($new_qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $new_qty;
    }

    return ['success' => true, 'message' => 'تمت إضافة المنتج إلى السلة بنجاح!'];
}

function update_cart_quantity($product_id, $qty) {
    init_cart();
    $product = get_product_by_id($product_id);
    if (!$product) {
        return ['success' => false, 'message' => 'المنتج غير موجود!'];
    }

    $qty = (int)$qty;
    if ($qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
        return ['success' => true, 'message' => 'تم حذف المنتج من السلة!'];
    }

    if ($qty > $product['stock']) {
        return ['success' => false, 'message' => "الكمية تتجاوز المخزون المتوفر ({$product['stock']})!"];
    }

    $_SESSION['cart'][$product_id] = $qty;
    return ['success' => true, 'message' => 'تم تحديث الكمية بنجاح!'];
}

function remove_from_cart($product_id) {
    init_cart();
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        return true;
    }
    return false;
}

function clear_cart() {
    $_SESSION['cart'] = [];
}

function get_cart_details() {
    init_cart();
    $items = [];
    $subtotal = 0;

    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $product = get_product_by_id($product_id);
        if ($product) {
            $item_total = (float)$product['price'] * (int)$qty;
            $subtotal += $item_total;
            $items[] = [
                'product' => $product,
                'quantity' => (int)$qty,
                'item_total' => $item_total
            ];
        }
    }

    $shipping = $subtotal > 0 ? 0.00 : 0.00; // Free shipping
    $total = $subtotal + $shipping;

    return [
        'items' => $items,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total' => $total,
        'count' => count($items)
    ];
}

// -------------------------------------------------------------
// Data Handling Functions (Orders)
// -------------------------------------------------------------
function get_orders() {
    if (!file_exists(ORDERS_FILE)) {
        file_put_contents(ORDERS_FILE, json_encode([]));
        return [];
    }
    $content = file_get_contents(ORDERS_FILE);
    $orders = json_decode($content, true);
    return is_array($orders) ? $orders : [];
}

function save_orders(array $orders) {
    return file_put_contents(
        ORDERS_FILE,
        json_encode(array_values($orders), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

function get_order_by_id($order_id) {
    $orders = get_orders();
    foreach ($orders as $order) {
        if ($order['id'] == $order_id) {
            return $order;
        }
    }
    return null;
}

function place_new_order($customer_data) {
    $cart_details = get_cart_details();
    if (empty($cart_details['items'])) {
        return ['success' => false, 'message' => 'السلة فارغة، لا يمكن إتمام الطلب!'];
    }

    // Verify stock and update product quantities
    $products = get_products();
    $updated_products = [];

    foreach ($cart_details['items'] as $item) {
        $product_id = $item['product']['id'];
        $qty_needed = $item['quantity'];

        foreach ($products as &$p) {
            if ($p['id'] == $product_id) {
                if ($p['stock'] < $qty_needed) {
                    return ['success' => false, 'message' => "عذراً، الكمية المتوفرة من {$p['name']} غير كافية!"];
                }
                $p['stock'] -= $qty_needed;
                break;
            }
        }
    }
    unset($p);

    // Save updated products stock
    save_products($products);

    // Create Order Object
    $orders = get_orders();
    $order_id = 'ORD-' . strtoupper(bin2hex(random_bytes(3))) . '-' . date('ymd');

    $order = [
        'id' => $order_id,
        'created_at' => date('Y-m-d H:i:s'),
        'customer' => [
            'name' => htmlspecialchars(trim($customer_data['name'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'email' => htmlspecialchars(trim($customer_data['email'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'phone' => htmlspecialchars(trim($customer_data['phone'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'address' => htmlspecialchars(trim($customer_data['address'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'city' => htmlspecialchars(trim($customer_data['city'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'notes' => htmlspecialchars(trim($customer_data['notes'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'payment_method' => htmlspecialchars(trim($customer_data['payment_method'] ?? 'cash_on_delivery'), ENT_QUOTES, 'UTF-8')
        ],
        'items' => array_map(function($item) {
            return [
                'product_id' => $item['product']['id'],
                'name' => $item['product']['name'],
                'price' => (float)$item['product']['price'],
                'quantity' => (int)$item['quantity'],
                'total' => (float)$item['item_total'],
                'image' => $item['product']['image'] ?? ''
            ];
        }, $cart_details['items']),
        'subtotal' => (float)$cart_details['subtotal'],
        'shipping' => (float)$cart_details['shipping'],
        'total' => (float)$cart_details['total'],
        'status' => 'قيد المعالجة'
    ];

    // Prepend new order to list
    array_unshift($orders, $order);
    save_orders($orders);

    // Empty cart
    clear_cart();

    return ['success' => true, 'order_id' => $order_id];
}

// -------------------------------------------------------------
// Formatting & Sanitization Utilities
// -------------------------------------------------------------
function format_price($price) {
    return '$' . number_format((float)$price, 2);
}

function sanitize($input) {
    return htmlspecialchars(trim($input ?? ''), ENT_QUOTES, 'UTF-8');
}
