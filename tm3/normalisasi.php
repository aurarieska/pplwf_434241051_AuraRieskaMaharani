<?php 
$email = "  John@Mail.Com  "; 
  
$email = trim($email);                 // menghapus spasi di awal dan akhir 
$email = strtolower($email);           // menormalkan ke huruf kecil 
  
echo $email . "<br>";                  // john@mail.com 
echo strlen($email) . "<br>";          // 13 
  
$bagian = explode("@", $email); 
print_r($bagian);                      // Array ( [0] => john [1] => mail.com ) 
  
var_dump(empty($bagian[1]));           // bool(false) 
?>