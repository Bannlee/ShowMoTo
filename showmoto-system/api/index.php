<?php
require_once __DIR__.'/../includes/bootstrap.php';
$pdo=db(); $action=$_GET['action']??'';
if ($_SERVER['REQUEST_METHOD'] === 'POST') verifyCsrf();
function needClient(): array { requireLogin(); if(currentUser()['role']!=='Client') jsonOut(['error'=>'Client account required'],403); return currentUser(); }
function needAdminApi(): array { requireAdmin(); return currentUser(); }
function seatIds(PDO $pdo,array $labels): array {
 if(!$labels || count($labels)>10) throw new RuntimeException('Choose between 1 and 10 seats.');
 $labels=array_values(array_unique(array_map(fn($s)=>strtoupper(trim((string)$s)),$labels)));
 if(count($labels)!==count($labels)) throw new RuntimeException('Invalid seats.');
 $out=[]; $q=$pdo->prepare("SELECT seat_id FROM seats WHERE CONCAT(row_label,seat_number)=?");
 foreach($labels as $s){ if(!preg_match('/^[A-H](?:[1-9]|10)$/',$s)) throw new RuntimeException('Invalid seat: '.$s); $q->execute([$s]); $id=$q->fetchColumn(); if(!$id) throw new RuntimeException('Unknown seat.'); $out[]=(int)$id; }
 return $out;
}
try {
 expireBookings($pdo);
 switch($action) {
 case 'session': jsonOut(['user'=>currentUser(),'csrf'=>csrfToken()]);
 case 'productions':
  $rows=$pdo->query("SELECT p.*, (SELECT MIN(s.show_date) FROM schedules s WHERE s.production_id=p.production_id AND s.status='Scheduled') first_date FROM productions p WHERE p.status NOT IN ('Draft','Archived') ORDER BY p.created_at DESC")->fetchAll();
  foreach($rows as &$p){$q=$pdo->prepare("SELECT schedule_id,show_date,show_time,ticket_price,status FROM schedules WHERE production_id=? AND status='Scheduled' ORDER BY show_date,show_time");$q->execute([$p['production_id']]);$p['schedules']=$q->fetchAll();}
  jsonOut(['productions'=>$rows,'promos'=>$pdo->query("SELECT code,description,discount_percent,min_seats,valid_until FROM promos WHERE is_active=1 AND (valid_from IS NULL OR valid_from<=CURDATE()) AND (valid_until IS NULL OR valid_until>=CURDATE())")->fetchAll()]);
 case 'production':
  $id=(int)($_GET['id']??0);$q=$pdo->prepare("SELECT * FROM productions WHERE production_id=? AND status NOT IN ('Draft','Archived')");$q->execute([$id]);$p=$q->fetch();if(!$p)jsonOut(['error'=>'Production not found'],404);
  $q=$pdo->prepare("SELECT s.*, (SELECT COUNT(*) FROM seats) seat_capacity, (SELECT COUNT(DISTINCT bs.seat_id) FROM booking_seats bs JOIN bookings b ON b.booking_id=bs.booking_id WHERE b.schedule_id=s.schedule_id AND b.status IN ('Pending','Proof Submitted','Confirmed','Completed')) taken FROM schedules s WHERE s.production_id=? AND s.status='Scheduled' ORDER BY show_date,show_time");$q->execute([$id]);$p['schedules']=$q->fetchAll();jsonOut($p);
 case 'schedule':
  $sid=(int)($_GET['schedule_id']??0);$q=$pdo->prepare("SELECT s.*,p.title FROM schedules s JOIN productions p ON p.production_id=s.production_id WHERE s.schedule_id=? AND s.status='Scheduled'");$q->execute([$sid]);$sch=$q->fetch();if(!$sch)jsonOut(['error'=>'Schedule not found'],404);jsonOut($sch);
 case 'seatmap':
  $sid=(int)($_GET['schedule_id']??0);$q=$pdo->prepare("SELECT schedule_id FROM schedules WHERE schedule_id=? AND status='Scheduled'");$q->execute([$sid]);if(!$q->fetch())jsonOut(['error'=>'Schedule not found'],404);
  $q=$pdo->prepare("SELECT CONCAT(s.row_label,s.seat_number) label, CASE WHEN b.status IN ('Confirmed','Completed') THEN 'booked' ELSE 'pending' END state FROM booking_seats bs JOIN seats s ON s.seat_id=bs.seat_id JOIN bookings b ON b.booking_id=bs.booking_id WHERE b.schedule_id=? AND b.status IN ('Pending','Proof Submitted','Confirmed','Completed')");$q->execute([$sid]);jsonOut(['taken'=>$q->fetchAll()]);
 case 'reserve':
  $u=needClient();$d=requestJson();$sid=(int)($d['schedule_id']??0);$labels=$d['seats']??[];$pdo->beginTransaction();
  $q=$pdo->prepare("SELECT * FROM schedules WHERE schedule_id=? AND status='Scheduled' FOR UPDATE");$q->execute([$sid]);$sch=$q->fetch();if(!$sch)throw new RuntimeException('Schedule unavailable.');
  $ids=seatIds($pdo,$labels);$ph=implode(',',array_fill(0,count($ids),'?'));
  $q=$pdo->prepare("SELECT COUNT(*) FROM booking_seats bs JOIN bookings b ON b.booking_id=bs.booking_id WHERE b.schedule_id=? AND bs.seat_id IN ($ph) AND b.status IN ('Pending','Proof Submitted','Confirmed','Completed')");$q->execute(array_merge([$sid],$ids));if((int)$q->fetchColumn())throw new RuntimeException('One or more seats have just been taken.');
  $subtotal=count($ids)*(float)$sch['ticket_price'];$discount=0;$promoId=null;$promoCode=null;
  if(!empty($d['promo_code'])){$q=$pdo->prepare("SELECT * FROM promos WHERE code=? AND is_active=1 AND (valid_from IS NULL OR valid_from<=CURDATE()) AND (valid_until IS NULL OR valid_until>=CURDATE()) FOR UPDATE");$q->execute([strtoupper(trim($d['promo_code']))]);$promo=$q->fetch();if(!$promo)throw new RuntimeException('Promo code is invalid or expired.');if(count($ids)<(int)$promo['min_seats'])throw new RuntimeException('Promo requires at least '.$promo['min_seats'].' seats.');$promoId=$promo['promo_id'];$promoCode=$promo['code'];$discount=round($subtotal*(float)$promo['discount_percent']/100,2);}
  $ref='SM-'.strtoupper(bin2hex(random_bytes(4)));$ins=$pdo->prepare("INSERT INTO bookings(booking_ref,user_id,schedule_id,status,promo_id,promo_code_snapshot,subtotal,discount_amount,total_amount,expires_at) VALUES(?,?,?,'Pending',?,?,?,?,?,DATE_ADD(NOW(),INTERVAL 12 HOUR))");$ins->execute([$ref,$u['user_id'],$sid,$promoId,$promoCode,$subtotal,$discount,$subtotal-$discount]);$bid=(int)$pdo->lastInsertId();
  $ins=$pdo->prepare("INSERT INTO booking_seats(booking_id,seat_id,price_snapshot) VALUES(?,?,?)");foreach($ids as $id)$ins->execute([$bid,$id,$sch['ticket_price']]);
  $pdo->prepare("INSERT INTO payments(booking_id,amount) VALUES(?,?)")->execute([$bid,$subtotal-$discount]);
  if($promoId)$pdo->prepare("INSERT INTO promo_usages(promo_id,booking_id,user_id) VALUES(?,?,?)")->execute([$promoId,$bid,$u['user_id']]);
  $pdo->commit();jsonOut(['ok'=>true,'booking_ref'=>$ref]);
 case 'my_bookings':
  $u=needClient();$q=$pdo->prepare("SELECT b.*,p.title,s.show_date,s.show_time,GROUP_CONCAT(CONCAT(se.row_label,se.seat_number) ORDER BY se.row_label,se.seat_number) seats,pay.status payment_status,pay.proof_path FROM bookings b JOIN schedules s ON s.schedule_id=b.schedule_id JOIN productions p ON p.production_id=s.production_id LEFT JOIN booking_seats bs ON bs.booking_id=b.booking_id LEFT JOIN seats se ON se.seat_id=bs.seat_id LEFT JOIN payments pay ON pay.booking_id=b.booking_id WHERE b.user_id=? GROUP BY b.booking_id ORDER BY b.created_at DESC");$q->execute([$u['user_id']]);jsonOut(['bookings'=>$q->fetchAll()]);
 case 'upload_proof':
  $u=needClient();$ref=$_POST['booking_ref']??'';$q=$pdo->prepare("SELECT * FROM bookings WHERE booking_ref=? AND user_id=? AND status='Pending' AND expires_at>NOW()");$q->execute([$ref,$u['user_id']]);$b=$q->fetch();if(!$b)throw new RuntimeException('Booking not found or hold expired.');
  if(empty($_FILES['proof'])||$_FILES['proof']['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Choose a payment screenshot.');$f=$_FILES['proof'];if($f['size']>5*1024*1024)throw new RuntimeException('Maximum upload size is 5 MB.');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext)throw new RuntimeException('Upload a JPG, PNG, or WEBP image.');
  $dir=APP_ROOT.'/uploads/payment-proofs';if(!is_dir($dir))mkdir($dir,0755,true);$name=bin2hex(random_bytes(16)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$name))throw new RuntimeException('Could not save proof.');
  $path='uploads/payment-proofs/'.$name;$pdo->prepare("UPDATE payments SET proof_path=?,status='Submitted',submitted_at=NOW() WHERE booking_id=?")->execute([$path,$b['booking_id']]);$pdo->prepare("UPDATE bookings SET status='Proof Submitted' WHERE booking_id=?")->execute([$b['booking_id']]);jsonOut(['ok'=>true]);
 case 'admin_bookings':
  needAdminApi();$rows=$pdo->query("SELECT b.*,u.full_name,p.title,s.show_date,s.show_time,GROUP_CONCAT(CONCAT(se.row_label,se.seat_number) ORDER BY se.row_label,se.seat_number) seats,pay.proof_path FROM bookings b LEFT JOIN users u ON u.user_id=b.user_id JOIN schedules s ON s.schedule_id=b.schedule_id JOIN productions p ON p.production_id=s.production_id LEFT JOIN booking_seats bs ON bs.booking_id=b.booking_id LEFT JOIN seats se ON se.seat_id=bs.seat_id LEFT JOIN payments pay ON pay.booking_id=b.booking_id GROUP BY b.booking_id ORDER BY b.created_at DESC")->fetchAll();jsonOut(['bookings'=>$rows]);
 case 'booking_status':
  $admin=needAdminApi();$d=requestJson();$ref=$d['booking_ref']??'';$status=$d['status']??'';if(!in_array($status,['Confirmed','Cancelled','Completed'],true))throw new RuntimeException('Invalid status.');$q=$pdo->prepare("SELECT booking_id FROM bookings WHERE booking_ref=?");$q->execute([$ref]);$id=$q->fetchColumn();if(!$id)throw new RuntimeException('Booking not found.');$pdo->prepare("UPDATE bookings SET status=?,verified_by=?,verified_at=NOW() WHERE booking_id=?")->execute([$status,$admin['user_id'],$id]);if($status==='Confirmed')$pdo->prepare("UPDATE payments SET status='Verified',verified_by=?,verified_at=NOW() WHERE booking_id=?")->execute([$admin['user_id'],$id]);jsonOut(['ok'=>true]);
 case 'walkin':
  $admin=needAdminApi();$d=requestJson();$sid=(int)($d['schedule_id']??0);$name=trim($d['guest_name']??'');$ids=seatIds($pdo,$d['seats']??[]);if(mb_strlen($name)<2)throw new RuntimeException('Enter guest name.');$pdo->beginTransaction();$q=$pdo->prepare("SELECT * FROM schedules WHERE schedule_id=? AND status='Scheduled' FOR UPDATE");$q->execute([$sid]);$sch=$q->fetch();if(!$sch)throw new RuntimeException('Schedule unavailable.');$ph=implode(',',array_fill(0,count($ids),'?'));$q=$pdo->prepare("SELECT COUNT(*) FROM booking_seats bs JOIN bookings b ON b.booking_id=bs.booking_id WHERE b.schedule_id=? AND bs.seat_id IN ($ph) AND b.status IN ('Pending','Proof Submitted','Confirmed','Completed')");$q->execute(array_merge([$sid],$ids));if($q->fetchColumn())throw new RuntimeException('A selected seat is already taken.');$total=count($ids)*(float)$sch['ticket_price'];$ref='SM-'.strtoupper(bin2hex(random_bytes(4)));$pdo->prepare("INSERT INTO bookings(booking_ref,schedule_id,walkin_name,booking_type,status,subtotal,total_amount) VALUES(?,?,?,'Walk-in','Confirmed',?,?)")->execute([$ref,$sid,$name,$total,$total]);$bid=(int)$pdo->lastInsertId();$ins=$pdo->prepare("INSERT INTO booking_seats(booking_id,seat_id,price_snapshot) VALUES(?,?,?)");foreach($ids as $id)$ins->execute([$bid,$id,$sch['ticket_price']]);$pdo->prepare("INSERT INTO payments(booking_id,amount,method,status,verified_by,verified_at) VALUES(?,?,'On-site','Verified',?,NOW())")->execute([$bid,$total,$admin['user_id']]);$pdo->commit();jsonOut(['ok'=>true,'booking_ref'=>$ref,'total'=>$total]);
 case 'admin_productions':
  needAdminApi();$rows=$pdo->query("SELECT p.*,COUNT(s.schedule_id) schedule_count FROM productions p LEFT JOIN schedules s ON s.production_id=p.production_id GROUP BY p.production_id ORDER BY p.created_at DESC")->fetchAll();jsonOut(['productions'=>$rows]);
 case 'save_production':
  $a=needAdminApi();
  $title=trim($_POST['title']??'');
  if($title==='') throw new RuntimeException('Production title is required.');
  $id=(int)($_POST['production_id']??0);
  $synopsis=trim($_POST['synopsis']??'');
  $status=$_POST['status']??'Showing Soon';
  if(!in_array($status,['Draft','Showing Soon','Now Showing','Ended','Archived'],true)) $status='Showing Soon';
  $start=$_POST['start_date']??''; $end=$_POST['end_date']??'';
  $start=$start!==''?$start:null; $end=$end!==''?$end:null;
  if($start && $end && $end<$start) throw new RuntimeException('Run end date cannot be earlier than its start date.');
  $posterPath=null;
  if(isset($_FILES['poster']) && $_FILES['poster']['error']!==UPLOAD_ERR_NO_FILE) {
    $f=$_FILES['poster'];
    if($f['error']!==UPLOAD_ERR_OK) throw new RuntimeException('Poster upload failed (PHP upload error '.$f['error'].').');
    if($f['size']>2*1024*1024) throw new RuntimeException('Poster must be 2 MB or smaller.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext=['image/jpeg'=>'jpg','image/png'=>'png'][$mime]??null;
    if(!$ext) throw new RuntimeException('Poster must be a valid JPG or PNG image.');
    $info=@getimagesize($f['tmp_name']);
    if(!$info) throw new RuntimeException('The selected poster is not a valid image.');
    $dir=APP_ROOT.'/uploads/posters';
    if(!is_dir($dir) && !mkdir($dir,0755,true) && !is_dir($dir)) throw new RuntimeException('Could not create uploads/posters. Check folder permissions.');
    if(!is_writable($dir)) throw new RuntimeException('The uploads/posters folder is not writable.');
    $filename=bin2hex(random_bytes(16)).'.'.$ext;
    if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$filename)) throw new RuntimeException('Could not save the poster file.');
    $posterPath='uploads/posters/'.$filename;
  }
  if($id) {
    $q=$pdo->prepare("SELECT poster_path FROM productions WHERE production_id=?");$q->execute([$id]);$old=$q->fetchColumn();
    if($old===false) throw new RuntimeException('Production not found.');
    if($posterPath) $q=$pdo->prepare("UPDATE productions SET title=?,synopsis=?,status=?,start_date=?,end_date=?,poster_path=? WHERE production_id=?");
    else $q=$pdo->prepare("UPDATE productions SET title=?,synopsis=?,status=?,start_date=?,end_date=? WHERE production_id=?");
    $args=[$title,$synopsis,$status,$start,$end];if($posterPath)$args[]=$posterPath;$args[]=$id;$q->execute($args);
    if($posterPath && $old && str_starts_with($old,'uploads/posters/')) { $oldFile=APP_ROOT.'/'.$old; if(is_file($oldFile)) @unlink($oldFile); }
  } else {
    $q=$pdo->prepare("INSERT INTO productions(title,synopsis,status,start_date,end_date,poster_path,created_by) VALUES(?,?,?,?,?,?,?)");
    $q->execute([$title,$synopsis,$status,$start,$end,$posterPath,$a['user_id']]);$id=(int)$pdo->lastInsertId();
  }
  jsonOut(['ok'=>true,'production_id'=>$id,'poster_path'=>$posterPath]);
 case 'save_schedule':
  needAdminApi();$d=requestJson();$id=(int)($d['schedule_id']??0);$args=[(int)$d['production_id'],$d['show_date'],$d['show_time'],(float)$d['ticket_price'],$d['status']??'Scheduled'];if($id){$args[]=$id;$q=$pdo->prepare("UPDATE schedules SET production_id=?,show_date=?,show_time=?,ticket_price=?,status=? WHERE schedule_id=?");}else{$q=$pdo->prepare("INSERT INTO schedules(production_id,show_date,show_time,ticket_price,status) VALUES(?,?,?,?,?)");}$q->execute($args);jsonOut(['ok'=>true,'schedule_id'=>$id?:$pdo->lastInsertId()]);
 case 'promos':
  $all=isset($_GET['admin']);if($all)needAdminApi();
  $rows=$pdo->query("SELECT promo_id,code,title,description,discount_percent,min_seats,valid_from,valid_until,is_active,max_uses FROM promos ".($all?'':'WHERE is_active=1 AND (valid_from IS NULL OR valid_from<=CURDATE()) AND (valid_until IS NULL OR valid_until>=CURDATE()) ')."ORDER BY promo_id DESC")->fetchAll();
  jsonOut(['promos'=>$rows]);
 case 'save_promo':
  needAdminApi();$d=requestJson();$code=strtoupper(trim($d['code']??''));$title=trim($d['title']??'');$description=trim($d['description']??'');$pct=(float)($d['discount_percent']??0);
  if(!preg_match('/^[A-Z0-9_-]{3,40}$/',$code)) throw new RuntimeException('Promo code must be 3–40 letters, numbers, underscores or hyphens.');
  if($title==='') throw new RuntimeException('Promo title is required.');
  if($pct<=0||$pct>100) throw new RuntimeException('Discount must be between 1 and 100%.');
  $id=(int)($d['promo_id']??0);$min=max(1,(int)($d['min_seats']??1));$from=($d['valid_from']??'')?:null;$until=($d['valid_until']??'')?:null;
  if($from && $until && $until<$from) throw new RuntimeException('Valid-until date cannot be earlier than valid-from date.');
  $active=isset($d['is_active'])?(int)(!!$d['is_active']):1;
  if($id){$q=$pdo->prepare("UPDATE promos SET code=?,title=?,description=?,discount_percent=?,min_seats=?,valid_from=?,valid_until=?,is_active=? WHERE promo_id=?");$q->execute([$code,$title,$description,$pct,$min,$from,$until,$active,$id]);if(!$q->rowCount() && !$pdo->query("SELECT 1 FROM promos WHERE promo_id=".(int)$id)->fetchColumn())throw new RuntimeException('Promo not found.');}
  else{$q=$pdo->prepare("INSERT INTO promos(code,title,description,discount_percent,min_seats,valid_from,valid_until,is_active) VALUES(?,?,?,?,?,?,?,?)");$q->execute([$code,$title,$description,$pct,$min,$from,$until,$active]);}
  jsonOut(['ok'=>true,'promo_id'=>$id?:$pdo->lastInsertId()]);
 case 'reports':
  needAdminApi();$rows=$pdo->query("SELECT p.title,
   (SELECT COUNT(*) FROM schedules sx JOIN bookings bx ON bx.schedule_id=sx.schedule_id WHERE sx.production_id=p.production_id AND bx.status IN ('Confirmed','Completed')) bookings,
   (SELECT COUNT(*) FROM schedules sx JOIN bookings bx ON bx.schedule_id=sx.schedule_id JOIN booking_seats bsx ON bsx.booking_id=bx.booking_id WHERE sx.production_id=p.production_id AND bx.status IN ('Confirmed','Completed')) seats,
   (SELECT COALESCE(SUM(bx.total_amount),0) FROM schedules sx JOIN bookings bx ON bx.schedule_id=sx.schedule_id WHERE sx.production_id=p.production_id AND bx.status IN ('Confirmed','Completed')) sales
   FROM productions p ORDER BY sales DESC")->fetchAll();jsonOut(['rows'=>$rows]);
 default: jsonOut(['error'=>'Unknown API action'],404);
 }
} catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); jsonOut(['error'=>$e->getMessage()],400); }
