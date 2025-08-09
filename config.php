<?php
$serverName = "lucaseduardo.database.windows.net"; // Nome do servidor no Azure
$databaseName = "lucaseduardo"; // Nome real do banco

$connectionOptions = array(
    "Database" => $databaseName,
    "Uid" => "lucaseduardo",
    "PWD" => "adsIFSP2025"
);

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$databaseName", $connectionOptions['Uid'], $connectionOptions['PWD']);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>
