<?php
// config/db.php
$host = "localhost";
$port = "5432";
$dbname = "elecservice_db";
$user = "postgres"; // ganti sesuai username PG-mu
$password = "postgres"; // ganti sesuai password

$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
$conn = pg_connect($conn_string);

if (!$conn) {
    die("Koneksi ke database gagal: " . pg_last_error());
}
?>