<?php
require_once 'DatabaseMySQL.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$id = (int) $_GET['id'];

$db = Database::getInstance();
$result = $db->query("DELETE FROM contracts WHERE id = ?", [$id]);

if ($result) {
    header("Location: read.php?deleted=1");
    exit;
} else {
    echo "Failed to delete contract";
}
