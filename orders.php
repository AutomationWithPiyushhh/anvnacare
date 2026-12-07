<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login");
    exit;
}

require_once 'config/database.php';

// --- INVOICE DOWNLOAD INTERCEPTOR ---
if (isset($_GET['download_invoice'])) {
    $orderId = (int)$_GET['download_invoice'];
    $userId = $_SESSION['user_id'];

    try {
        // Fetch Order
        $stmt = $pdo->prepare("SELECT o.*, a.name as receiver_name, a.phone, a.address_line1, a.address_line2, a.city, a.state, a.pincode 
            FROM orders o
            LEFT JOIN addresses a ON o.address_id = a.id
            WHERE o.id = ? AND o.user_id = ?");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();

        if (!$order) {
            die("Order not found or access denied.");
        }

        // Fetch Order Items
        $itemsStmt = $pdo->prepare("SELECT oi.*, 
            COALESCE(m.name, p.name, t.name) as item_name
            FROM order_items oi
            LEFT JOIN medicines m ON oi.item_id = m.id AND oi.item_type = 'medicine'
            LEFT JOIN products p ON oi.item_id = p.id AND oi.item_type = 'product'
            LEFT JOIN tests t ON oi.item_id = t.id AND oi.item_type = 'test'
            WHERE oi.order_id = ?");
        $itemsStmt->execute([$orderId]);
        $items = $itemsStmt->fetchAll();

        // Generate download file
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="invoice-' . $order['order_number'] . '.txt"');

        echo "========================================================\n";
        echo "                     ANVNA CARE                         \n";
        echo "            HEALTHCARE COMPANION PLATFORM               \n";
        echo "               https://anvnacare.com                    \n";
        echo "========================================================\n\n";
        echo "INVOICE DETAILS\n";
        echo "--------------------------------------------------------\n";
        echo "Order Number   : " . $order['order_number'] . "\n";
        echo "Order Status   : " . $order['order_status'] . "\n";
        echo "Date & Time    : " . $order['created_at'] . "\n";
        echo "Payment Mode   : " . $order['payment_method'] . "\n";
        echo "Payment Status : " . $order['payment_status'] . "\n\n";

        echo "SHIPPING ADDRESS\n";
        echo "--------------------------------------------------------\n";
        echo "Receiver       : " . $order['receiver_name'] . "\n";
        echo "Phone          : " . $order['phone'] . "\n";
        echo "Address        : " . $order['address_line1'] . ", " . $order['address_line2'] . "\n";
        echo "City/State/Pin : " . $order['city'] . ", " . $order['state'] . " - " . $order['pincode'] . "\n\n";

        echo "BILLING ITEMS\n";
        echo "--------------------------------------------------------\n";
        printf("%-30s %-10s %-10s %-10s\n", "Item Name", "Type", "Qty", "Price");
        echo "--------------------------------------------------------\n";
        foreach ($items as $item) {
            printf("%-30s %-10s %-10s ₹%-10.2f\n", 
                substr($item['item_name'], 0, 28), 
                ucfirst($item['item_type']), 
                $item['quantity'], 
                $item['price']
            );
        }
        echo "--------------------------------------------------------\n";
        printf("%-30s %-10s %-10s ₹%-10.2f\n", "Subtotal Items Total", "", "", $order['total_amount']);
        printf("%-30s %-10s %-10s -₹%-10.2f\n", "Coupon Discount Applied", "", "", $order['discount_amount']);
        echo "--------------------------------------------------------\n";
        printf("%-30s %-10s %-10s ₹%-10.2f\n", "NET AMOUNT PAID", "", "", $order['net_amount']);
        echo "========================================================\n";
        echo "         Thank you for choosing ANVNA Care!             \n";
        echo "========================================================\n";
        exit;

    } catch (PDOException $e) {
        error_log('Invoice generation error: ' . $e->getMessage());
        die("Error generating invoice. Please try again later.");
    }
}

require_once 'includes/header.php';
$userId = $_SESSION['user_id'];

try {
    // Fetch all user orders
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log('Orders page error: ' . $e->getMessage());
    die("A database error occurred. Please try again later.");
}
?>

<div class="container my-4">
    <!-- Breadcrumb Header -->
    <div class="mb-4">
        <h2 class="fw-bold text-success" id="ordersTitle" data-testid="orders-title">My Orders History</h2>
        <p class="text-muted">Track order status, delivery progress, and download invoices</p>
    </div>

    <!-- Orders Accordion List -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <?php if (empty($orders)): ?>
                <div class="text-center py-5 glass-card border-0" id="emptyOrders" data-testid="empty-orders-box">
                    <i class="bi bi-box-seam text-muted" style="font-size: 3.5rem;"></i>
                    <p class="text-muted mt-2">You have not placed any orders yet.</p>
                    <a href="medicines" class="btn btn-primary-custom btn-sm" id="shopMedsBtn" data-testid="shop-meds-btn">Shop Medicines</a>
                </div>
            <?php else: ?>
                <div class="accordion" id="ordersAccordion" data-testid="orders-accordion">
                    <?php foreach ($orders as $index => $order): ?>
                        <?php 
                        // Fetch Items inside each order
                        $itemsStmt = $pdo->prepare("SELECT oi.*, 
                            COALESCE(m.name, p.name, t.name) as item_name
                            FROM order_items oi
                            LEFT JOIN medicines m ON oi.item_id = m.id AND oi.item_type = 'medicine'
                            LEFT JOIN products p ON oi.item_id = p.id AND oi.item_type = 'product'
                            LEFT JOIN tests t ON oi.item_id = t.id AND oi.item_type = 'test'
                            WHERE oi.order_id = ?");
                        $itemsStmt->execute([$order['id']]);
                        $orderItems = $itemsStmt->fetchAll();
                        ?>

                        <div class="accordion-item border-0 mb-3 shadow-sm rounded overflow-hidden" data-testid="order-item-card-<?= $order['id'] ?>">
                            <h2 class="accordion-header" id="heading<?= $order['id'] ?>">
                                <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?> bg-light text-dark fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $order['id'] ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $order['id'] ?>" id="orderAccordionHeader-<?= $order['id'] ?>" data-testid="order-accordion-header">
                                    <div class="d-flex justify-content-between align-items-center w-100 me-3 flex-wrap gap-2">
                                        <div>
                                            <span class="text-success fw-bold" id="orderNum-<?= $order['id'] ?>" data-testid="order-number">Order #<?= htmlspecialchars($order['order_number']) ?></span>
                                            <small class="text-muted ms-2">(<?= date('M d, Y', strtotime($order['created_at'])) ?>)</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="badge bg-success-subtle text-success px-3 py-1" id="orderStatus-<?= $order['id'] ?>" data-testid="order-status"><?= htmlspecialchars($order['order_status']) ?></span>
                                            <span class="fw-bold text-dark" id="orderNetAmt-<?= $order['id'] ?>" data-testid="order-net-amount">₹<?= number_format($order['net_amount'], 2) ?></span>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse<?= $order['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="heading<?= $order['id'] ?>" data-bs-parent="#ordersAccordion">
                                <div class="accordion-body bg-white p-4">

                                    <?php
                                    $steps = ['Placed', 'Processing', 'Shipped', 'Delivered'];
                                    $currentStatus = $order['order_status'];
                                    $isCancelled = ($currentStatus === 'Cancelled');
                                    $activeIndex = array_search($currentStatus, $steps, true);
                                    if ($activeIndex === false) $activeIndex = 0;
                                    ?>
                                    <?php if ($isCancelled): ?>
                                        <div class="alert alert-danger py-2 px-3 small mb-3 d-flex align-items-center gap-2" data-testid="order-cancelled-banner-<?= $order['id'] ?>">
                                            <i class="bi bi-x-circle-fill"></i>
                                            <span>This order has been <strong>Cancelled</strong>.</span>
                                        </div>
                                    <?php else: ?>
                                        <div class="order-stepper" data-testid="order-stepper-<?= $order['id'] ?>">
                                            <?php foreach ($steps as $sIdx => $stepLabel): ?>
                                                <?php $done = ($sIdx <= $activeIndex); ?>
                                                <div class="order-step <?= $done ? 'done' : '' ?>">
                                                    <div class="order-step-circle">
                                                        <?= $done ? '<i class="bi bi-check-lg"></i>' : ($sIdx + 1) ?>
                                                    </div>
                                                    <div class="small fw-semibold <?= $done ? 'text-success' : 'text-muted' ?>"><?= $stepLabel ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <h6 class="fw-bold text-secondary mb-3">Purchased Items</h6>
                                    <div class="table-responsive mb-3">
                                        <table class="table align-middle table-sm" data-testid="order-items-table">
                                            <thead>
                                                <tr class="table-light">
                                                    <th>Item Description</th>
                                                    <th>Type</th>
                                                    <th class="text-center">Qty</th>
                                                    <th class="text-end">Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orderItems as $item): ?>
                                                    <tr>
                                                        <td class="fw-medium text-dark"><?= htmlspecialchars($item['item_name']) ?></td>
                                                        <td><span class="badge bg-secondary"><?= ucfirst($item['item_type']) ?></span></td>
                                                        <td class="text-center"><?= $item['quantity'] ?></td>
                                                        <td class="text-end fw-semibold text-success">₹<?= number_format($item['price'], 2) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="row align-items-center">
                                        <!-- Shipping / Coupon details -->
                                        <div class="col-md-7 mb-3 mb-md-0 small text-muted">
                                            <div>Payment Method: <strong><?= $order['payment_method'] ?></strong></div>
                                            <div>Payment Status: <strong class="text-success"><?= $order['payment_status'] ?></strong></div>
                                            <div>Subtotal Amount: <strong>₹<?= number_format($order['total_amount'], 2) ?></strong></div>
                                            <div>Coupon Discount: <strong class="text-danger">-₹<?= number_format($order['discount_amount'], 2) ?></strong></div>
                                        </div>

                                        <!-- Invoice Buttons -->
                                        <div class="col-md-5 text-md-end d-flex justify-content-md-end gap-2 flex-wrap">
                                            <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-2" onclick="printOrderInvoice(<?= $order['id'] ?>, <?= htmlspecialchars(json_encode($order['order_number']), ENT_QUOTES) ?>)" data-testid="print-invoice-btn-<?= $order['id'] ?>">
                                                <i class="bi bi-printer-fill"></i> Print / Save PDF
                                            </button>
                                            <a href="orders?download_invoice=<?= $order['id'] ?>" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-2" id="downloadInvoiceBtn-<?= $order['id'] ?>" data-testid="download-invoice-btn">
                                                <i class="bi bi-file-earmark-arrow-down-fill"></i> Download TXT
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function printOrderInvoice(orderId, orderNumber) {
    const collapseEl = document.getElementById('collapse' + orderId);
    if (!collapseEl) return;
    const tableHtml = collapseEl.querySelector('.table-responsive')?.innerHTML || '';
    const summaryHtml = collapseEl.querySelector('.col-md-7')?.innerHTML || '';
    const win = window.open('', '_blank', 'width=800,height=650');
    if (!win) return;
    win.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Invoice - ${orderNumber}</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>body { padding: 32px; font-family: system-ui, sans-serif; }</style>
        </head>
        <body>
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <h3 class="text-success fw-bold mb-0">ANVNA Care</h3>
                    <small class="text-muted">Healthcare Companion Platform</small>
                </div>
                <div class="text-end">
                    <h5 class="mb-0">Order #${orderNumber}</h5>
                </div>
            </div>
            ${tableHtml}
            <div class="mt-4 pt-3 border-top">${summaryHtml}</div>
            <script>window.onload = function() { window.print(); };<\/script>
        </body>
        </html>
    `);
    win.document.close();
}
</script>

<?php
require_once 'includes/footer.php';
?>
