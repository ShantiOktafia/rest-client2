<?php
$api_key = "f121adc8cd3049eb8e5f7c47ed6ee676";

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$country = isset($_GET['country']) ? $_GET['country'] : 'global';

// daftar nama negara untuk pencarian
$country_names = [
    'us' => 'United States', 'id' => 'Indonesia', 'jp' => 'Japan',
    'gb' => 'United Kingdom', 'de' => 'Germany', 'fr' => 'France',
    'au' => 'Australia', 'kr' => 'South Korea', 'global' => 'Global'
];

$country_name = isset($country_names[$country]) ? $country_names[$country] : 'Global';

// buat query pencarian agar selalu menampilkan berita (tidak kosong)
$query = '';
if ($country != 'global' && $category != 'all') {
    $query = urlencode($country_name . " " . $category);
} elseif ($country != 'global') {
    $query = urlencode($country_name);
} elseif ($category != 'all') {
    $query = urlencode($category);
} else {
    $query = urlencode("breaking news world OR technology OR science OR business OR health");
}

// panggil endpoint everything agar selalu ada hasil
$url = "https://newsapi.org/v2/everything?q={$query}&language=en&sortBy=publishedAt&apiKey={$api_key}";
$data = http_request_get($url);
$hasil = json_decode($data, true);
?>

<h2 class="text-center text-warning mb-4">📰 All Global News</h2>

<form method="GET" class="row justify-content-center mb-4">
    <input type="hidden" name="page" value="news">
    <div class="col-md-4">
        <label class="form-label">Select Category (optional):</label>
        <select name="category" class="form-control">
            <?php
            $categories = [
                'all' => 'All Topics', 'general' => 'General', 'business' => 'Business',
                'technology' => 'Technology', 'sports' => 'Sports', 'health' => 'Health',
                'science' => 'Science', 'entertainment' => 'Entertainment'
            ];
            foreach ($categories as $key => $val) {
                $selected = ($category == $key) ? 'selected' : '';
                echo "<option value='$key' $selected>$val</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Select Country (optional):</label>
        <select name="country" class="form-control">
            <?php
            foreach ($country_names as $key => $val) {
                $selected = ($country == $key) ? 'selected' : '';
                echo "<option value='$key' $selected>$val</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-warning w-100 fw-bold">Show News</button>
    </div>
</form>

<div class="row">
<?php
if (is_array($hasil) && isset($hasil['status']) && $hasil['status'] == 'ok' && isset($hasil['articles']) && count($hasil['articles']) > 0) {
    foreach ($hasil['articles'] as $row) {
        $img = $row['urlToImage'] ?? 'placeholder.jpg';
        $title = htmlspecialchars($row['title'] ?? '(No Title)');
        $author = htmlspecialchars($row['author'] ?? 'Unknown Author');
        $desc = htmlspecialchars($row['description'] ?? '');
        $url_berita = htmlspecialchars($row['url'] ?? '#');
        echo "
        <div class='col-md-4 mb-4'>
            <div class='card h-100 shadow-sm bg-dark text-light'>
                <img src='$img' class='card-img-top' height='180' alt='News Image'>
                <div class='card-body'>
                    <p><i>By $author</i></p>
                    <p><strong>$title</strong></p>
                    <p class='small text-muted'>$desc</p>
                    <a href='$url_berita' target='_blank' class='btn btn-outline-warning btn-sm'>Read More</a>
                </div>
            </div>
        </div>";
    }
} else {
    echo "<div class='col-12 text-center'><p>No articles found at the moment.</p></div>";
}
?>
</div>
