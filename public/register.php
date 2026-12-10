<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/app/Auth/Auth.php';

use ResellNom\Auth\Auth;

$pdo = db();
$auth = new Auth($pdo);
if ($auth->user()) { header('Location: /'); exit; }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf((string)($_POST['csrf'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        if ($name === '' || mb_strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException('Enter a valid name/email and a password of at least 12 characters.');
        }
        $stmt = $pdo->prepare("INSERT INTO users(parent_id,role,name,email,password_hash,status,currency) VALUES(NULL,'client',?,?,?,'active','BDT')");
        $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT)]);
        if ($auth->attempt($email, $password)) { header('Location: /'); exit; }
        header('Location: /login.php'); exit;
    } catch (PDOException $e) {
        $error = $e->getCode() === '23000' ? 'An account with this email already exists.' : 'Registration could not be completed.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
function h(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account · ResellNom</title>
<style>body{font-family:system-ui;background:#f4f6fa;display:grid;place-items:center;min-height:100vh;margin:0;color:#172033}.card{background:#fff;width:min(440px,92vw);padding:30px;border-radius:16px;box-shadow:0 12px 35px #0f172a12}label{display:block;font-weight:700;font-size:13px;margin:12px 0 5px}input{width:100%;box-sizing:border-box;padding:12px;border:1px solid #d8dee9;border-radius:8px}button{width:100%;padding:12px;border:0;border-radius:8px;background:#172033;color:#fff;font-weight:800;margin-top:18px}.err{background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px}.muted{color:#64748b;font-size:13px}a{color:#2563eb}</style></head><body><main class="card"><h1>Create your account</h1><p class="muted">Register to order hosting, domains and servers.</p><?php if($error): ?><div class="err"><?=h($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><label>Full name</label><input name="name" maxlength="150" required autocomplete="name"><label>Email address</label><input type="email" name="email" required autocomplete="email"><label>Password</label><input type="password" name="password" minlength="12" required autocomplete="new-password"><button type="submit">Create account</button></form><p class="muted">Already registered? <a href="/login.php">Sign in</a></p></main></body></html>
