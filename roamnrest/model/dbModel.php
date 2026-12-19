<?php
// STUB (Sharjil's file). Prepared-statement helpers; every user value is bound, never concatenated.
require_once __DIR__ . '/../config.php';
function db_query($sql, $types = '', $values = []) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if ($types !== '') mysqli_stmt_bind_param($stmt, $types, ...$values);
    mysqli_stmt_execute($stmt);
    return $stmt;
}
function db_rows($sql, $types = '', $values = []) {
    return mysqli_fetch_all(mysqli_stmt_get_result(db_query($sql, $types, $values)), MYSQLI_ASSOC);
}
function db_one($sql, $types = '', $values = []) {
    $rows = db_rows($sql, $types, $values);
    return $rows[0] ?? null;
}
// For INSERT/UPDATE/DELETE: returns affected rows.
function db_exec($sql, $types = '', $values = []) {
    return mysqli_stmt_affected_rows(db_query($sql, $types, $values));
}
function db_insert_id() { global $conn; return mysqli_insert_id($conn); }
