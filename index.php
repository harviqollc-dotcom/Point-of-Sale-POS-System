<?php
require_once 'includes/auth.php'; require_login();
$pageTitle='Dashboard';
$totalProducts=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalSales=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$transactions=(int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$lowStock=(int)$pdo->query('SELECT COUNT(*) FROM products WHERE quantity <= reorder_level')->fetchColumn();
$recent=$pdo->query('SELECT s.id,s.receipt_no,s.total,s.created_at,u.name cashier FROM sales s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 8')->fetchAll();
require 'includes/header.php'; ?>
<h1>Dashboard</h1><p class="muted">Today's point-of-sale overview.</p><section class="stats"><div class="stat"><span>Products</span><strong><?=$totalProducts?></strong></div><div class="stat"><span>Sales today</span><strong><?=money($totalSales)?></strong></div><div class="stat"><span>Transactions today</span><strong><?=$transactions?></strong></div><div class="stat"><span>Low-stock products</span><strong><?=$lowStock?></strong></div></section>
<div class="panel"><div class="panel-head"><h2>Recent transactions</h2><a class="btn" href="sales.php">Start a sale</a></div><div class="table-wrap"><table><thead><tr><th>Receipt</th><th>Date</th><th>Cashier</th><th>Total</th><th></th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?=e($r['receipt_no'])?></td><td><?=e($r['created_at'])?></td><td><?=e($r['cashier'])?></td><td><?=money($r['total'])?></td><td><a href="receipt.php?id=<?=$r['id']?>" target="_blank">View receipt</a></td></tr><?php endforeach; ?><?php if(!$recent): ?><tr><td colspan="5">No sales recorded yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
