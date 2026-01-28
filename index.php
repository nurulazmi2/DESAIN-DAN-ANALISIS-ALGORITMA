<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mangkasaratta' - Kamus Bahasa Makassar-Indonesia Online">
    <title>Mangkasaratta' - Kamus Makassar-Indonesia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>Mangkasaratta'</h1>
            <p class="subtitle">Kamus Bahasa Makassar - Indonesia</p>
        </header>

        <!-- Search Form -->
        <div class="search-box">
            <form method="GET" action="">
                <div class="search-options">
                    <label class="radio-container">Semua
                        <input type="radio" name="mode" value="all" <?php echo (!isset($_GET['mode']) || $_GET['mode'] == 'all') ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                    </label>
                    <label class="radio-container">Makassar -> Indonesia
                        <input type="radio" name="mode" value="makassar" <?php echo (isset($_GET['mode']) && $_GET['mode'] == 'makassar') ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                    </label>
                    <label class="radio-container">Indonesia -> Makassar
                        <input type="radio" name="mode" value="indonesia" <?php echo (isset($_GET['mode']) && $_GET['mode'] == 'indonesia') ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                    </label>
                </div>
                <div class="input-group">
                    <input 
                        type="text" 
                        name="q" 
                        id="search-input"
                        placeholder="Cari kata..." 
                        value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                        autocomplete="off">
                    <button type="submit" id="search-button">Cari</button>
                </div>
            </form>
        </div>

        <!-- Results -->
        <div class="results">
            <?php
            require_once 'search.php';
            
            $query = isset($_GET['q']) ? trim($_GET['q']) : '';
            $mode = isset($_GET['mode']) ? $_GET['mode'] : 'all';
            $totalKamus = countKamus();
            
            if (!empty($query)) {
                // Pencarian dengan Boyer-Moore
                $results = searchKamus($query, $mode);
                $count = count($results);
                
                echo '<div class="result-info">';
                echo '<p>Hasil pencarian untuk "<strong>' . htmlspecialchars($query) . '</strong>": ' . $count . ' kata ditemukan</p>';
                
                $modeText = 'Semua Bahasa';
                if ($mode == 'makassar') $modeText = 'Makassar -> Indonesia';
                if ($mode == 'indonesia') $modeText = 'Indonesia -> Makassar';
                
                echo '<p class="mode-info">Mode: ' . $modeText . '</p>';
                echo '<p class="algorithm-info">Menggunakan algoritma Boyer-Moore</p>';
                echo '</div>';
                
                if ($count > 0) {
                    echo '<table class="kamus-table">';
                    echo '<thead><tr><th>No</th><th>Makassar</th><th>Indonesia</th></tr></thead>';
                    echo '<tbody>';
                    
                    $no = 1;
                    foreach ($results as $row) {
                        $makassar = htmlspecialchars($row['makassar']);
                        $indonesia = htmlspecialchars($row['indonesia']);
                        
                        // Highlight kata yang cocok
                        if ($row['match_type'] == 'makassar') {
                            $makassar = highlightMatch($makassar, $query);
                        } else {
                            $indonesia = highlightMatch($indonesia, $query);
                        }
                        
                        echo '<tr>';
                        echo '<td>' . $no++ . '</td>';
                        echo '<td>' . $makassar . '</td>';
                        echo '<td>' . $indonesia . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody></table>';
                } else {
                    echo '<div class="no-result">';
                    echo '<p>Kata tidak ditemukan dalam kamus.</p>';
                    echo '<p>Coba kata lain atau periksa ejaan Anda.</p>';
                    echo '</div>';
                }
            } else {
                // Tampilkan semua data
                $allData = getAllKamus();
                
                echo '<div class="result-info">';
                echo '<p>Total kata dalam kamus: <strong>' . $totalKamus . '</strong> kata</p>';
                echo '</div>';
                
                echo '<table class="kamus-table">';
                echo '<thead><tr><th>No</th><th>Makassar</th><th>Indonesia</th></tr></thead>';
                echo '<tbody>';
                
                $no = 1;
                foreach ($allData as $row) {
                    echo '<tr>';
                    echo '<td>' . $no++ . '</td>';
                    echo '<td>' . htmlspecialchars($row['makassar']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['indonesia']) . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            }
            
            /**
             * Fungsi untuk highlight kata yang cocok
             */
            function highlightMatch($text, $query) {
                $pattern = '/(' . preg_quote($query, '/') . ')/i';
                return preg_replace($pattern, '<mark>$1</mark>', $text);
            }
            ?>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; 2026 Mangkasaratta' - Kamus Bahasa Makassar-Indonesia</p>
            <p class="footer-note">Menggunakan algoritma Boyer-Moore String Matching</p>
        </footer>
    </div>
</body>
</html>
