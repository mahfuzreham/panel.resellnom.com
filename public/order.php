<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/app/Auth/Auth.php';

use ResellNom\Auth\Auth;

$pdo = db();
$auth = new Auth($pdo);
$user = $auth->requireRole(['client','reseller','sub_reseller','admin']);
$productId = (int)($_GET['product'] ?? $_POST['product_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM catalog_products WHERE id=? AND status='active' LIMIT 1");
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); exit('Product not found or unavailable.'); }
$error = null;
$createdInvoice = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf((string)($_POST['csrf'] ?? ''));
        $pdo->beginTransaction();
        $orderNumber = 'RN-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $invoiceNumber = 'INV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $total = (float)$product['setup_fee'] + (float)$product['recurring_price'];
        $order = $pdo->prepare("INSERT INTO service_orders(user_id,order_number,status,subtotal,tax_total,total,currency) VALUES(?,?,'awaiting_payment',?,0,?,?)");
        $order->execute([(int)$user['id'],$orderNumber,$total,$total,$product['currency']]);
        $orderId = (int)$pdo->lastInsertId();
        $item = $pdo->prepare("INSERT INTO service_order_items(order_id,product_id,description,quantity,unit_price,setup_fee,line_total,billing_cycle) VALUES(?,?,?,?,?,?,?,?)");
        $item->execute([$orderId,$productId,$product['name'],1,$product['recurring_price'],$product['setup_fee'],$total,$product['billing_cycle']]);
        $invoice = $pdo->prepare("INSERT INTO billing_invoices(user_id,order_id,invoice_number,status,issue_date,due_date,subtotal,tax_total,total,currency) VALUES(?,?,?,'unpaid',CURRENT_DATE(),DATE_ADD(CURRENT_DATE(),INTERVAL 3 DAY),?,0,?,?)");
        $invoice->execute([(int)$user['id'],$orderId,$invoiceNumber,$total,$total,$product['currency']]);
        $invoiceId = (int)$pdo->lastInsertId();
        $invoiceItem = $pdo->prepare("INSERT INTO billing_invoice_items(invoice_id,description,quantity,unit_price,line_total) VALUES(?,?,1,?,?)");
        $invoiceItem->execute([$invoiceId,$product['name'],$total,$total]);
        $pdo->commit();
        $createdInvoice = ['number'=>$invoiceNumber,'total'=>$total,'currency'=>$product['currency']];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = 'Unable to create order: ' . $e->getMessage();
    }
}
function h(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Order · ResellNom</title><style>body{font-family:system-ui;background:#f4f6fa;color:#172033;margin:0;display:grid;place-items:center;min-height:100vh}.card{background:#fff;width:min(540px,92vw);padding:26px;border-radius:15px;box-shadow:0 10px 30px #0001}.muted{color:#64748b}.price{font-size:26px;font-weight:900;margin:14px 0}.btn{padding:12px 16px;background:#172033;color:#fff;border:0;border-radius:8px;font-weight:800;cursor:pointer}.ok{padding:12px;background:#dcfce7;color:#166534;border-radius:8px}.err{padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px}</style></head><body><main class="card"><p><a href="/products.php">← Back to services</a></p><h1>Confirm your order</h1><h2><?=h($product['name'])?></h2><p class="muted"><?=h($product['product_group'])?> · <?=h(str_replace('_',' ',$product['billing_cycle']))?></p><div class="price"><?=h($product['currency'])?> <?=number_format((float)$product['recurring_price'] + (float)$product['setup_fee'],2)?></div><p class="muted">Includes the first billing period and setup fee, if applicable. An invoice will be created for payment. Provisioning will only happen after payment is verified.</p>
<?php if($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>
<?php if($createdInvoice): ?><div class="ok"><strong>Order created.</strong><br>Invoice: <?=h($createdInvoice['number'])?><br>Amount due: <?=h($createdInvoice['currency'])?> <?=number_format($createdInvoice['total'],2)?><br>Status: Unpaid. Payment instructions and verification are the next billing milestone.</div><p><a href="/products.php">Return to services</a></p>
<?php else: ?><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="product_id" value="<?=$productId?>"><button class="btn" type="submit">Create order & invoice</button></form><?php endif; ?></main></body></html>
