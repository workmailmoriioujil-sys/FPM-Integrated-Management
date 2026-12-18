<?php
declare(strict_types=1);
$configFile=__DIR__.'/config/database.php'; $databaseReady=is_file($configFile);
$summary=['income'=>0,'expense'=>0]; $transactions=[]; $dbError=null;
$month=$_GET['month']??date('Y-m');
if(!preg_match('/^\\d{4}-\\d{2}$/',$month)) $month=date('Y-m');
if($databaseReady){
 try{
  require $configFile;
  $start=$month.'-01'; $end=date('Y-m-d',strtotime($start.' +1 month'));
  $q=$pdo->prepare("SELECT COALESCE(SUM(CASE WHEN transaction_type='income' THEN amount ELSE 0 END),0) income, COALESCE(SUM(CASE WHEN transaction_type='expense' THEN amount ELSE 0 END),0) expense FROM transactions WHERE transaction_date>=:s AND transaction_date<:e");
  $q->execute(['s'=>$start,'e'=>$end]); $summary=$q->fetch()?:$summary;
  $q=$pdo->prepare("SELECT t.transaction_date,t.transaction_type,t.description,t.amount,o.name outlet_name,c.name category_name FROM transactions t JOIN outlets o ON o.id=t.outlet_id JOIN categories c ON c.id=t.category_id WHERE t.transaction_date>=:s AND t.transaction_date<:e ORDER BY t.transaction_date DESC,t.id DESC LIMIT 50");
  $q->execute(['s'=>$start,'e'=>$end]); $transactions=$q->fetchAll();
 }catch(Throwable $e){$dbError='Database belum siap. Periksa konfigurasi dan impor database/schema.sql.';}
}
function e(string $s):string{return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}
function rupiah(float $n):string{return 'Rp '.number_format($n,0,',','.');}
$net=(float)$summary['income']-(float)$summary['expense'];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#102c24"><title>FPM Integrated Management</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="topbar"><a class="brand" href="./"><span class="brand-mark">F</span><span><small>PT FAJAR PERKASA MANDIRI</small><strong>FPM Management</strong></span></a><span class="topbar-note">INTERNAL SYSTEM</span></header>
<main class="container"><section class="welcome"><div><p class="eyebrow">FINANCE OVERVIEW</p><h1>Ringkasan Keuangan</h1><p class="muted">Pantau kondisi keuangan operasional dalam satu tempat.</p></div><form method="get" class="period"><label for="month">Periode laporan</label><div class="period-controls"><input id="month" type="month" name="month" value="<?=e($month)?>"><button type="submit">Tampilkan</button></div></form></section>
<?php if(!$databaseReady||$dbError):?><section class="notice"><strong>Persiapan sistem</strong><p><?=!$databaseReady?'Database belum dikonfigurasi. Salin config/database.example.php menjadi config/database.php setelah menyiapkan MySQL.':e($dbError)?></p></section><?php endif;?>
<section class="metrics"><article class="metric"><span>Total pemasukan</span><strong><?=rupiah((float)$summary['income'])?></strong><small>Periode terpilih</small></article><article class="metric"><span>Total pengeluaran</span><strong><?=rupiah((float)$summary['expense'])?></strong><small>Periode terpilih</small></article><article class="metric net"><span>Hasil bersih</span><strong><?=rupiah($net)?></strong><small>Pemasukan dikurangi pengeluaran</small></article></section>
<section class="panel"><div class="panel-heading"><div><p class="eyebrow">CATATAN KEUANGAN</p><h2>Transaksi terbaru</h2></div><span class="count"><?=count($transactions)?> data</span></div>
<?php if(!$transactions):?><div class="empty"><strong>Belum ada transaksi.</strong><p>Modul pencatatan transaksi menjadi tahap pengembangan berikutnya.</p></div><?php else:?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Outlet</th><th>Keterangan</th><th>Kategori</th><th>Jenis</th><th class="right">Nominal</th></tr></thead><tbody><?php foreach($transactions as $t):?><tr><td><?=e(date('d/m/Y',strtotime($t['transaction_date'])))?></td><td><?=e($t['outlet_name'])?></td><td><?=e($t['description'])?></td><td><?=e($t['category_name'])?></td><td><span class="tag <?=$t['transaction_type']==='income'?'in':'out'?>"><?=$t['transaction_type']==='income'?'Masuk':'Keluar'?></span></td><td class="right"><?=rupiah((float)$t['amount'])?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<footer>FPM Integrated Management · Tahap 1 — Finance</footer></main></body></html>