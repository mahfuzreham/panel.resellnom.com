<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/app/Auth/Auth.php';

use ResellNom\Auth\Auth;

$pdo = db();
$auth = new Auth($pdo);
$user = $auth->user();
$products = $pdo->query("SELECT id,name,product_group,product_type,description,setup_fee,recurring_price,currency,billing_cycle FROM catalog_products WHERE status='active' ORDER BY sort_order,id")->fetchAll();
function h(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Services · ResellNom</title>
<style>*{box-sizing:border-box}body{margin:0;background:#f4f6fa;color:#172033;font-family:Inter,system-ui,sans-serif}.wrap{max-width:1100px;margin:30px auto;padding:0 18px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.head a{color:#2563eb;text-decoration:none;font-weight:700}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(245px,1fr));gap:16px}.card{background:#fff;border:1px solid #e5eaf1;border-radius:15px;padding:20px;box-shadow:0 8px 25px #0f172a0a}.tag{font-size:11px;text-transform:uppercase;color:#2563eb;font-weight:900;letter-spacing:.08em}.price{font-size:25px;font-weight:900;margin:15px 0 3px}.muted{color:#64748b;font-size:13px;line-height:1.55}.btn{display:inline-block;background:#172033;color:#fff;text-decoration:none;padding:10px 14px;border-radius:8px;font-weight:800;font-size:13px;margin-top:14px}.empty{background:#fff;padding:24px;border-radius:12px;color:#64748b}</style></head><body><main class="wrap"><div class="head"><div><h1>Hosting & Server Services</h1><p class="muted">Choose a service from the ResellNom catalog.</p></div><a href="<?= $user ? '/' : '/login.php' ?>">← <?= $user ? 'Dashboard' : 'Sign in' ?></a></div>
<?php if(!$products): ?><div class="empty">No products are available right now. Please check again later.</div><?php else: ?><section class="grid"><?php foreach($products as $p): ?><article class="card"><div class="tag"><?=h(str_replace('_',' ',$p['product_type']))?></div><h2><?=h($p['name'])?></h2><p class="muted"><?=nl2br(h($p['description'] ?? ''))?></p><div class="price"><?=h($p['currency'])?> <?=number_format((float)$p['recurring_price'],2)?></div><div class="muted"><?=h(str_replace('_',' ',$p['billing_cycle']))?> · Setup <?=h($p['currency'])?> <?=number_format((float)$p['setup_fee'],2)?></div><a class="btn" href="<?= $user ? '/order.php?product='.(int)$p['id'] : '/login.php' ?>"><?= $user ? 'Order service' : 'Sign in to order' ?></a></article><?php endforeach; ?></section><?php endif; ?></main></body></html>
