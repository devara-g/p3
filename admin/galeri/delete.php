<?php

/**
 * Delete Galeri
 * File ini menangani penghapusan foto galeri
 */

// TODO: Include database connection
// require_once '../../config/database.php';

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // TODO: Get image path from database before deleting
    // $query = "SELECT foto FROM galeri WHERE id = ?";
    // $stmt = $conn->prepare($query);
    // $stmt->bind_param("i", $id);
    // $stmt->execute();
    // $result = $stmt->get_result();
    // $galeri = $result->fetch_assoc();

    // TODO: Delete image file
    // if ($galeri && file_exists('../../uploads/galeri/' . $galeri['foto'])) {
    //     unlink('../../uploads/galeri/' . $galeri['foto']);
    // }

    // TODO: Delete from database
    // $query = "DELETE FROM galeri WHERE id = ?";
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
