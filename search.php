<?php
/**
 * Search Functions
 * Mangkasarata' - Kamus Bahasa Makassar-Indonesia
 */

require_once 'config.php';
require_once 'boyer_moore.php';

/**
 * Mencari kata dalam kamus menggunakan algoritma Boyer-Moore
 * @param string $query - Kata yang dicari
 * @param string $mode - Mode pencarian ('all', 'makassar', 'indonesia')
 * @return array - Array hasil pencarian
 */
function searchKamus($query, $mode = 'all') {
    global $conn;
    
    $results = array();
    $query = trim($query);
    
    if (empty($query)) {
        return $results;
    }
    
    // Ambil semua data dari database
    $sql = "SELECT id, makassar, indonesia FROM kamus ORDER BY makassar ASC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $matchMakassar = false;
            $matchIndonesia = false;
            
            // Cek berdasarkan mode
            if ($mode == 'all' || $mode == 'makassar') {
                $matchMakassar = boyerMooreSearch($row['makassar'], $query);
            }
            
            if ($mode == 'all' || $mode == 'indonesia') {
                $matchIndonesia = boyerMooreSearch($row['indonesia'], $query);
            }
            
            if ($matchMakassar || $matchIndonesia) {
                // Tentukan tipe match utama jika mode spesifik
                $matchType = 'makassar';
                if ($matchIndonesia && !$matchMakassar) {
                    $matchType = 'indonesia';
                } else if ($matchMakassar) {
                    $matchType = 'makassar';
                }
                
                $results[] = array(
                    'id' => $row['id'],
                    'makassar' => $row['makassar'],
                    'indonesia' => $row['indonesia'],
                    'match_type' => $matchType
                );
            }
        }
    }
    
    return $results;
}

/**
 * Mengambil semua data kamus
 * @return array - Array semua data kamus
 */
function getAllKamus() {
    global $conn;
    
    $results = array();
    
    $sql = "SELECT id, makassar, indonesia FROM kamus ORDER BY makassar ASC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    }
    
    return $results;
}

/**
 * Menghitung jumlah total kata dalam kamus
 * @return int - Jumlah kata
 */
function countKamus() {
    global $conn;
    
    $sql = "SELECT COUNT(*) as total FROM kamus";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    return 0;
}
?>
