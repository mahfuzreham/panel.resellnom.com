<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/config/bootstrap.php';
require dirname(__DIR__, 2) . '/app/Auth/Auth.php';

use ResellNom\Auth\Auth;

$pdo = db();
$auth = new Auth($pdo);
$admin = $auth->requireRole(['admin']);
$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf((string)($_POST['csrf'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $group = trim((string)($_POST['product_group'] ?? ''));
        $type = (string)($_POST['product_type'] ?? 'other');
        $description = trim((string)($_POST['description'] ?? ''));
        $setup = filter_var($_POST['setup_fee'] ?? null, FILTER_VALIDATE_FLOAT);
        $price = filter_var($_POST['recurring_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $currency = strtoupper(trim((string)($_POST['currency'] ?? 'BDT')));
        $cycle = (string)($_POST['billing_cycle'] ?? 'monthly');
        $status = (string)($_POST['status'] ?? 'draft');
        $allowedTypes = ['shared_hosting','reseller_hosting','vps','dedicated_server','ssl','other'];
        $allowedCycles = ['one_time','monthly','quarterly','semi_annually','annually','biennially','triennially'];
        $allowedStatuses = ['draft','active','hidden','retired'];
        if ($name === '' || $group === '' || !in_array($type, $allowedTypes, true) || !in_array($cycle, $allowedCycles, true) || !in_array($status, $allowedStatuses, true)) {
            throw new RuntimeException('Please complete all required product fields.');
        }
        if ($setup === false || $price === false || $setup < 0 || $price < 0 || !preg_match('/^[A-Z]{3}$/', $currency)) {
            throw new RuntimeException('Enter valid non-negative prices and a three-letter currency code.');
        }
        $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        $slug .= '-' . bin2hex(random_bytes(3));
        $stmt = $pdo->prepare('INSERT INTO catalog_products(product_group,product_type,name,slug,description,setup_fee,recurring_price,currency,billing_cycle,status) VALUES(?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$group,$type,$name,$slug,$description !== '' ? $description : null,$setup,$price,$currency,$cycle,$status]);
        $message = 'Product created successfully.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
$products = $pdo->query('SELECT id,name,product_group,product_type,setup_fee,recurring_price,currency,billing_cycle,status,created_at FROM catalog_products ORDER BY id DESC LIMIT 200')->fetchAll();
function h(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Products · ResellNom</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4f6fa;color:#172033;font-family:Inter,system-ui,sans-serif}.wrap{max-width:1200px;margin:28px auto;padding:0 18px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.top a{color:#2563eb;text-decoration:none;font-weight:700}.grid{display:grid;grid-template-columns:340px 1fr;gap:18px;align-items:start}.card{background:#fff;border:1px solid #e5eaf1;border-radius:15px;padding:20px;box-shadow:0 8px 25px #0f172a0a}label{display:block;font-size:13px;font-weight:700;margin:12px 0 5px}input,select,textarea{width:100%;padding:10px;border:1px solid #d8dee9;border-radius:8px;font:inherit}textarea{min-height:80px}button{margin-top:15px;padding:11px 16px;border:0;border-radius:8px;background:#172033;color:#fff;font-weight:800;cursor:pointer}.ok,.err{padding:11px 14px;border-radius:9px;margin:12px 0}.ok{background:#dcfce7;color:#166534}.err{background:#fee2e2;color:#991b1b}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{text-align:left;padding:11px;border-bottom:1px solid #edf0f5;font-size:13px}th{color:#64748b}.status{font-weight:800;text-transform:capitalize}@media(max-width:850px){.grid{grid-template-columns:1fr}}
</style></head><body><main class="wrap">
<div class="top"><div><h1>Product Catalog</h1><p>Manage hosting, VPS, dedicated server, SSL and other sellable services.</p></div><a href="/">← Dashboard</a></div>
<?php if($message): ?><div class="ok"><?=h($message)?></div><?php endif; ?><?php if($error): ?><div class="err"><?=h($error)?></div><?php endif; ?>
<div class="grid"><section class="card"><h2>Create product</h2><form method="post">
<input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
<label>Product name</label><input name="name" maxlength="190" required placeholder="Starter Shared Hosting">
<label>Product group</label><input name="product_group" maxlength="80" required placeholder="Shared Hosting">
<label>Product type</label><select name="product_type"><?php foreach(['shared_hosting'=>'Shared Hosting','reseller_hosting'=>'Reseller Hosting','vps'=>'VPS','dedicated_server'=>'Dedicated Server','ssl'=>'SSL','other'=>'Other'] as $k=>$v): ?><option value="<?=h($k)?>"><?=h($v)?></option><?php endforeach; ?></select>
<label>Description</label><textarea name="description"></textarea>
<label>Setup fee</label><input type="number" name="setup_fee" min="0" step="0.01" value="0.00" required>
<label>Recurring price</label><input type="number" name="recurring_price" min="0" step="0.01" value="0.00" required>
<label>Currency</label><input name="currency" value="BDT" maxlength="3" pattern="[A-Za-z]{3}" required>
<label>Billing cycle</label><select name="billing_cycle"><?php foreach(['one_time','monthly','quarterly','semi_annually','annually','biennially','triennially'] as $cycle): ?><option value="<?=h($cycle)?>"><?=h(ucwords(str_replace('_',' ',$cycle)))?></option><?php endforeach; ?></select>
<label>Status</label><select name="status"><option value="draft">Draft</option><option value="active">Active</option><option value="hidden">Hidden</option></select>
<button type="submit">Create product</button></form></section>
<section class="card"><h2>Products (<?=count($products)?>)</h2><div class="table-wrap"><table><thead><tr><th>Name</th><th>Group / Type</th><th>Price</th><th>Cycle</th><th>Status</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><strong><?=h($p['name'])?></strong><br><small>#<?=h($p['id'])?></small></td><td><?=h($p['product_group'])?><br><small><?=h(str_replace('_',' ',$p['product_type']))?></small></td><td><?=h($p['currency'])?> <?=number_format((float)$p['recurring_price'],2)?><br><small>Setup <?=number_format((float)$p['setup_fee'],2)?></small></td><td><?=h(str_replace('_',' ',$p['billing_cycle']))?></td><td class="status"><?=h($p['status'])?></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="5">No products created yet. Use the form to add your first product.</td></tr><?php endif; ?>
</tbody></table></div></section></div></main></body></html>
