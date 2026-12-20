<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
header('Content-Type: application/json; charset=utf-8');
$cfg = require __DIR__.'/config.php';
function out($d,$c=200){http_response_code($c);echo json_encode($d,JSON_UNESCAPED_UNICODE);exit;}
function err($m,$c=400){out(['error'=>$m],$c);}
set_exception_handler(fn($e)=>err('Terjadi kesalahan server.',500));
try{$d=$cfg['db'];$db=new PDO("mysql:host=$d[host];dbname=$d[name];charset=utf8mb4",$d['user'],$d['pass'],
 [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(Throwable $e){err('Basis data tidak dapat dihubungi.',500);}
$m=$_SERVER['REQUEST_METHOD'];$p=array_values(array_filter(explode('/',$_SERVER['PATH_INFO']??'')));
$in=json_decode(file_get_contents('php://input'),true)?:[];
$r=$p[0]??'';$id=isset($p[1])&&ctype_digit($p[1])?(int)$p[1]:null;
const URG=['rendah','sedang','darurat'];const STAT=['menunggu','diperiksa','selesai','batal'];
function s($v,$max){return mb_substr(trim((string)$v),0,$max);}

if($r==='login'&&$m==='POST'){
  $st=$db->prepare('SELECT * FROM users WHERE username=?');$st->execute([s($in['username']??'',50)]);$u=$st->fetch();
  if(!$u||!password_verify((string)($in['password']??''),$u['password_hash']))err('Nama pengguna atau kata sandi salah.',401);
  session_regenerate_id(true);$_SESSION['uid']=$u['id'];out(['ok'=>true,'username'=>$u['username']]);}
if($r==='logout'&&$m==='POST'){session_destroy();out(['ok'=>true]);}
if(empty($_SESSION['uid']))err('Silakan masuk dulu.',401);

if($r==='pets'&&!$id&&$m==='GET'){ // cari lewat nama hewan ATAU nomor HP pemilik
  $q=s($_GET['q']??'',80);$like='%'.addcslashes($q,'%_').'%';$ph='%'.preg_replace('/\D/','',$q).'%';
  $st=$db->prepare("SELECT * FROM pets WHERE name LIKE ? OR owner_name LIKE ? OR (? <> '%%' AND REPLACE(REPLACE(owner_phone,'-',''),' ','') LIKE ?) ORDER BY name LIMIT 30");
  $st->execute([$like,$like,$ph,$ph]);out($st->fetchAll());}
if($r==='pets'&&!$id&&$m==='POST'){
  $n=s($in['name']??'',80);$sp=s($in['species']??'',40);$o=s($in['owner_name']??'',100);$ph=s($in['owner_phone']??'',20);
  $age=$in['age_years']??null;
  if(!$n||!$sp||!$o)err('Nama hewan, jenis, dan nama pemilik wajib diisi.',422);
  if(!preg_match('/^[0-9+\- ]{8,20}$/',$ph))err('Nomor HP tidak valid.',422);
  if($age!==null&&$age!==''&&(!is_numeric($age)||$age<0||$age>50))err('Umur tidak valid.',422);
  $db->prepare('INSERT INTO pets(name,species,age_years,owner_name,owner_phone) VALUES(?,?,?,?,?)')->execute([$n,$sp,$age===''?null:$age,$o,$ph]);
  out(['id'=>(int)$db->lastInsertId()],201);}
if($r==='pets'&&$id&&$m==='GET'){
  $st=$db->prepare('SELECT * FROM pets WHERE id=?');$st->execute([$id]);$pet=$st->fetch();if(!$pet)err('Hewan tidak ditemukan.',404);
  $st=$db->prepare('SELECT id,arrived_at,complaint,summary,urgency,status FROM visits WHERE pet_id=? ORDER BY arrived_at DESC');$st->execute([$id]);
  out(['pet'=>$pet,'visits'=>$st->fetchAll()]);}

if($r==='visits'&&!$id&&$m==='POST'){
  $pid=(int)($in['pet_id']??0);$c=s($in['complaint']??'',2000);$sum=s($in['summary']??'',300)?:null;
  $u=$in['urgency']??'sedang';$src=($in['urgency_source']??'manual')==='ai'?'ai':'manual';
  if(!$c)err('Keluhan wajib diisi.',422);if(!in_array($u,URG,true))err('Urgensi tidak valid.',422);
  $st=$db->prepare('SELECT 1 FROM pets WHERE id=?');$st->execute([$pid]);if(!$st->fetch())err('Hewan tidak ditemukan.',404);
  $db->prepare('INSERT INTO visits(pet_id,complaint,summary,urgency,urgency_source) VALUES(?,?,?,?,?)')->execute([$pid,$c,$sum,$u,$src]);
  out(['id'=>(int)$db->lastInsertId()],201);}
if($r==='visits'&&$id&&$m==='PATCH'){ // ubah status/urgensi; tidak ada hapus kunjungan
  $f=[];$v=[];
  if(isset($in['status'])){if(!in_array($in['status'],STAT,true))err('Status tidak valid.',422);$f[]='status=?';$v[]=$in['status'];}
  if(isset($in['urgency'])){if(!in_array($in['urgency'],URG,true))err('Urgensi tidak valid.',422);$f[]='urgency=?';$v[]=$in['urgency'];$f[]="urgency_source='manual'";}
  if(!$f)err('Tidak ada yang diubah.',422);$v[]=$id;
  $st=$db->prepare('UPDATE visits SET '.implode(',',$f).' WHERE id=?');$st->execute($v);
  $chk=$db->prepare('SELECT 1 FROM visits WHERE id=?');$chk->execute([$id]);$chk->fetch()?out(['ok'=>true]):err('Kunjungan tidak ditemukan.',404);}
if($r==='visits'&&$id&&$m==='DELETE')err('Kunjungan tidak dapat dihapus. Tandai sebagai batal.',405);

if($r==='queue'&&$m==='GET'){
  out($db->query("SELECT v.id,v.urgency,v.urgency_source,v.status,v.summary,v.complaint,v.arrived_at,p.id pet_id,p.name,p.species,p.owner_name,p.owner_phone
   FROM visits v JOIN pets p ON p.id=v.pet_id WHERE v.status IN('menunggu','diperiksa')
   ORDER BY (v.urgency='darurat') DESC, v.arrived_at ASC, v.id ASC")->fetchAll());}

if($r==='ai'&&($p[1]??'')==='triage'&&$m==='POST'){
  $c=s($in['complaint']??'',2000);if(!$c)err('Keluhan kosong.',422);$a=$cfg['ai'];
  $body=['model'=>$a['model'],'temperature'=>0.2,'messages'=>[
   ['role'=>'system','content'=>'Kamu asisten triase klinik hewan. Ringkas keluhan pemilik jadi 1-2 kalimat Bahasa Indonesia dan usulkan urgensi: rendah, sedang, atau darurat. DILARANG memberi diagnosis dan DILARANG menyebut nama obat. Balas HANYA JSON: {"ringkasan":"...","urgensi":"rendah|sedang|darurat"}'],
   ['role'=>'user','content'=>$c]]];
  $ch=curl_init($a['url']);curl_setopt_array($ch,[CURLOPT_POST=>1,CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>$a['timeout'],CURLOPT_CONNECTTIMEOUT=>5,
   CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$a['key']],CURLOPT_POSTFIELDS=>json_encode($body)]);
  $res=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
  $fail=fn()=>out(['error'=>'AI sedang tidak bisa dipakai. Pilih urgensi dan isi ringkasan secara manual.','manual'=>true],503);
  if($res===false||$code!==200)$fail();
  $txt=json_decode($res,true)['choices'][0]['message']['content']??'';
  $txt=preg_replace('/^```(?:json)?|```$/m','',trim($txt));$j=json_decode(trim($txt),true);
  // pemeriksaan keluaran sebelum dipakai
  if(!is_array($j)||!is_string($j['ringkasan']??null)||!in_array($j['urgensi']??'',URG,true))$fail();
  $rg=trim($j['ringkasan']);
  if($rg===''||mb_strlen($rg)>300||preg_match('/\b(mg|ml|tablet|kapsul|suntik|antibiotik|diagnosis|didiagnosa|terkena)\b/i',$rg))$fail();
  out(['summary'=>$rg,'urgency'=>$j['urgensi'],'source'=>'ai']);}
err('Endpoint tidak ditemukan.',404);
