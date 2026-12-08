<?php
require_once BASE_PATH . '/core/Controller.php';

class OrderController extends Controller {
    
    public function index() {
        $this->requireAuth();
        
        $orderModel = $this->model('Order');
        
        $filters = [
            'order_number' => isset($_GET['order_number']) ? $this->sanitize($_GET['order_number']) : null,
            'start_date' => isset($_GET['start_date']) ? $this->sanitize($_GET['start_date']) : null,
            'end_date' => isset($_GET['end_date']) ? $this->sanitize($_GET['end_date']) : null,
            'payment_status' => isset($_GET['payment_status']) ? $this->sanitize($_GET['payment_status']) : null
        ];
        
        $data = [
            'page_title' => 'Orders',
            'orders' => $orderModel->getAll($filters),
            'filters' => $filters
        ];
        
        $this->view('orders/index', $data);
    }
    
    public function create() {
        $this->requireAuth();
        
        $menuModel = $this->model('Menu');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customer_name = $this->sanitize($_POST['customer_name'] ?? '');
            $payment_method = $this->sanitize($_POST['payment_method'] ?? 'Cash');
            if (!in_array($payment_method, ['Cash', 'Card', 'Digital Wallet'], true)) {
                $payment_method = 'Cash';
            }
            
            $items = [];
            $order_total = 0.0;
            $errors = [];
            
            // Rebuild every line from the database so prices and stock
            // cannot be tampered with from the browser.
            if (isset($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $menu_id = (int)($item['menu_id'] ?? 0);
                    $quantity = (int)($item['quantity'] ?? 0);
                    
                    if ($menu_id <= 0 || $quantity <= 0) {
                        continue;
                    }
                    
                    $menu_item = $menuModel->getById($menu_id);
                    
                    if (!$menu_item || $menu_item['status'] !== 'Available') {
                        $errors[] = 'One of the selected items is no longer available.';
                        continue;
                    }
                    
                    if ((int)$menu_item['stock'] < $quantity) {
                        $errors[] = 'Not enough stock for ' . $menu_item['name'] . '.';
                        continue;
                    }
                    
                    $price = (float)$menu_item['price'];
                    $subtotal = $price * $quantity;
                    
                    $items[] = [
                        'menu_id' => $menu_id,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal
                    ];
                    
                    $order_total += $subtotal;
                }
            }
            
            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
            } elseif (empty($items)) {
                $_SESSION['error'] = 'Please add at least one item to the order';
            } else {
                $order_data = [
                    'user_id' => $_SESSION['user_id'],
                    'customer_name' => $customer_name !== '' ? $customer_name : 'Walk-in Customer',
                    'total_amount' => $order_total,
                    'payment_method' => $payment_method,
                    'payment_status' => 'Paid'
                ];
                
                $orderModel = $this->model('Order');
                $order_id = $orderModel->create($order_data, $items);
                
                if ($order_id) {
                    $_SESSION['success'] = 'Order created successfully';
                    $this->redirect('/order/receipt/' . $order_id);
                } else {
                    $_SESSION['error'] = 'Failed to create order. Please check stock availability.';
                }
            }
        }
        
        $data = [
            'page_title' => 'New Order',
            'menu_items' => $menuModel->getAvailable()
        ];
        
        $this->view('orders/create', $data);
    }
    
    public function receipt($id) {
        $this->requireAuth();
        
        $orderModel = $this->model('Order');
        $order = $orderModel->getById($id);
        
    // In receipt() method
if (!$order) {
    $_SESSION['error'] = 'Order not found';  // Fixed typo
    $this->redirect('/order');
}
        
        $data = [
            'page_title' => 'Order Receipt',
            'order' => $order,
            'items' => $orderModel->getOrderItems($id)
        ];
        
        $this->view('orders/receipt', $data);
    }
    
    public function cancel($id) {
        $this->requireAdmin();
        
        $orderModel = $this->model('Order');
        
        if ($orderModel->cancelOrder($id)) {
            $_SESSION['success'] = 'Order cancelled and stock restored';
        } else {
            $_SESSION['error'] = 'Failed to cancel order';
        }
        
        $this->redirect('/order');
    }
}
?>