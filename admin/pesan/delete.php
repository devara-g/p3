<?php

/**
 * Delete Pesan
 * File ini menangani penghapusan pesan
 */

// TODO: Include database connection
// require_once '../../config/database.php';

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // TODO: Delete from database
    // $query = "DELETE FROM pesan WHERE id = ?";
    // $stmt = $conn->prepare($query);
    // $stmt->bind_param("i", $id);
    // $stmt->execute();

    // Redirect dengan pesan sukses
    header("Location: index.php?deleted=1");
    exit();
} else {
    // ID tidak valid
    header("Location: index.php?error=invalid_id");
    exit();
}
