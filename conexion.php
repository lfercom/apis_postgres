<?php
//$host = "db.wimwbsakhhtvagdfvyuu.supabase.co";
$host = "db.tqcwyvxazixpniikuyql.supabase.co";
$port = 5432;
$dbname = "postgres";
$user = "postgres";
$password = "sena_tolima";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $conexion = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}
?>
