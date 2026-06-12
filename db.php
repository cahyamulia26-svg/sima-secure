<?php

$conn = new mysqli(
"localhost",
"root",
"",
"secure_db"
);

if($conn->connect_error){
die("Koneksi gagal");
}

?>