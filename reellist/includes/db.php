<?php
/**
 * Reellist - Database Connection
 * Sesi 1: Persiapan & Database
 */

// Konfigurasi database
$db_host = 'localhost';
$db_name = 'reellist';
$db_user = 'root';
$db_pass = ''; // Sesuaikan dengan password MySQL Anda
$db_charset = 'utf8mb4';

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $db_charset COLLATE utf8mb4_unicode_ci"
    ];

    $pdo = new PDO($dsn, $db_user, $db_pass, $options);

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Koneksi database gagal. Silakan periksa konfigurasi.");
}

/**
 * Fungsi helper untuk eksekusi query dengan prepared statement
 * @param PDO $pdo
 * @param string $sql
 * @param array $params
 * @return PDOStatement
 */
function dbQuery($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fungsi helper untuk fetch single row
 */
function dbFetchOne($pdo, $sql, $params = []) {
    return dbQuery($pdo, $sql, $params)->fetch();
}

/**
 * Fungsi helper untuk fetch all rows
 */
function dbFetchAll($pdo, $sql, $params = []) {
    return dbQuery($pdo, $sql, $params)->fetchAll();
}

/**
 * Fungsi helper untuk insert dan return last insert ID
 */
function dbInsert($pdo, $sql, $params = []) {
    dbQuery($pdo, $sql, $params);
    return $pdo->lastInsertId();
}

/**
 * Fungsi helper untuk update/delete dan return affected rows
 */
function dbExecute($pdo, $sql, $params = []) {
    $stmt = dbQuery($pdo, $sql, $params);
    return $stmt->rowCount();
}
