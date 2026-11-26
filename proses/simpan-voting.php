<?php
require_once '../config/koneksi.php';if($_SERVER['REQUEST_METHOD']!=='POST')go('../pages/voting.php');check_csrf();
$token=voter_token_hash();$kid=(int)($_POST['kontestan_id']??0);
try{
 $conn->begin_transaction();
 $s=$conn->prepare("SELECT kategori FROM kontestan WHERE id=? FOR UPDATE");$s->bind_param('i',$kid);$s->execute();$k=$s->get_result()->fetch_assoc();if(!$k)throw new Exception('Kontestan tidak ditemukan.');
 $ins=$conn->prepare("INSERT INTO voting(user_id,kontestan_id,kategori,voter_token) VALUES(NULL,?,?,?)");$ins->bind_param('iss',$kid,$k['kategori'],$token);$ins->execute();
 $ins=$conn->prepare("INSERT INTO voting(user_id,kontestan_id,kategori,voter_token) VALUES(NULL,?,?,?)");$ins->bind_param('iss',$kid,$k['kategori'],$token);$ins->execute();
 $conn->commit();flash('Satu suara untuk kontestan berhasil ditambahkan.');
}catch(Throwable $ex){$conn->rollback();flash($ex instanceof mysqli_sql_exception?'Suara tidak dapat disimpan. Silakan coba lagi.':$ex->getMessage(),'danger');}
go('../pages/voting.php');
