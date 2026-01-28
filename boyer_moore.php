<?php
/**
 * Boyer-Moore String Matching Algorithm
 * Mangkasarata' - Kamus Bahasa Makassar-Indonesia
 */

/**
 * Membuat tabel Bad Character untuk algoritma Boyer-Moore
 * @param string $pattern - Pattern yang dicari
 * @return array - Tabel bad character
 */
function badCharacterTable($pattern) {
    $table = array();
    $patternLength = strlen($pattern);
    
    // Inisialisasi semua karakter dengan panjang pattern
    for ($i = 0; $i < 256; $i++) {
        $table[chr($i)] = $patternLength;
    }
    
    // Hitung posisi terakhir setiap karakter di pattern (kecuali karakter terakhir)
    for ($i = 0; $i < $patternLength - 1; $i++) {
        $table[$pattern[$i]] = $patternLength - 1 - $i;
    }
    
    return $table;
}

/**
 * Algoritma Boyer-Moore untuk mencari pattern dalam text
 * @param string $text - Text yang akan dicari
 * @param string $pattern - Pattern yang dicari
 * @return bool - True jika ditemukan, false jika tidak
 */
function boyerMooreSearch($text, $pattern) {
    // Konversi ke lowercase untuk case-insensitive search
    $text = strtolower($text);
    $pattern = strtolower($pattern);
    
    $textLength = strlen($text);
    $patternLength = strlen($pattern);
    
    // Jika pattern lebih panjang dari text, pasti tidak ditemukan
    if ($patternLength > $textLength || $patternLength == 0) {
        return false;
    }
    
    // Buat tabel bad character
    $badChar = badCharacterTable($pattern);
    
    // Mulai pencarian
    $shift = 0;
    
    while ($shift <= $textLength - $patternLength) {
        $j = $patternLength - 1;
        
        // Bandingkan pattern dari kanan ke kiri
        while ($j >= 0 && $pattern[$j] == $text[$shift + $j]) {
            $j--;
        }
        
        // Jika semua karakter cocok
        if ($j < 0) {
            return true; // Pattern ditemukan
        }
        
        // Geser pattern berdasarkan bad character rule
        $char = $text[$shift + $j];
        if (isset($badChar[$char])) {
            $shift += max(1, $badChar[$char] - ($patternLength - 1 - $j));
        } else {
            $shift += $patternLength;
        }
    }
    
    return false; // Pattern tidak ditemukan
}

/**
 * Mencari posisi pattern dalam text (mengembalikan semua posisi)
 * @param string $text - Text yang akan dicari
 * @param string $pattern - Pattern yang dicari
 * @return array - Array posisi ditemukan pattern
 */
function boyerMooreSearchPositions($text, $pattern) {
    $positions = array();
    
    // Konversi ke lowercase untuk case-insensitive search
    $textLower = strtolower($text);
    $patternLower = strtolower($pattern);
    
    $textLength = strlen($textLower);
    $patternLength = strlen($patternLower);
    
    if ($patternLength > $textLength || $patternLength == 0) {
        return $positions;
    }
    
    $badChar = badCharacterTable($patternLower);
    $shift = 0;
    
    while ($shift <= $textLength - $patternLength) {
        $j = $patternLength - 1;
        
        while ($j >= 0 && $patternLower[$j] == $textLower[$shift + $j]) {
            $j--;
        }
        
        if ($j < 0) {
            $positions[] = $shift;
            $shift += 1; // Lanjut cari posisi berikutnya
        } else {
            $char = $textLower[$shift + $j];
            if (isset($badChar[$char])) {
                $shift += max(1, $badChar[$char] - ($patternLength - 1 - $j));
            } else {
                $shift += $patternLength;
            }
        }
    }
    
    return $positions;
}
?>
