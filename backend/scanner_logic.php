<?php
// backend/scanner_logic.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/prompts.php';

// Helper: Fetch URL with browser-like headers
function fetch_real_url($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local/demo simplicity
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    // Mimic Chrome
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
    
    $data = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ["status" => "error", "message" => $error];
    }
    return ["status" => "success", "content" => $data];
}

// Helper: Extract links and titles based on keywords (Heuristic "AI")
function extract_opportunities($html, $base_url) {
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    
    // Look for all links
    $nodes = $xpath->query('//a');
    
    $found_items = [];
    $keywords = ['Notification', 'Exam', 'Result', 'Admit Card', 'Apply', 'Recruitment', 'Vacancy'];
    
    foreach ($nodes as $node) {
        $text = trim($node->textContent);
        $href = $node->getAttribute('href');
        
        // Filter empty or useless links
        if (strlen($text) < 5) continue;
        
        // Check for keywords
        $is_relevant = false;
        foreach ($keywords as $kw) {
            if (stripos($text, $kw) !== false) {
                $is_relevant = true;
                break;
            }
        }
        
        if ($is_relevant) {
            // Fix relative URLs
            if (strpos($href, 'http') === false) {
                $href = rtrim($base_url, '/') . '/' . ltrim($href, '/');
            }
            
            // Determine Category
            $cat = 'Latest Job';
            if (stripos($text, 'Result') !== false) $cat = 'Result';
            elseif (stripos($text, 'Admit Card') !== false) $cat = 'Admit Card';
            elseif (stripos($text, 'Answer Key') !== false) $cat = 'Answer Key';
            
            $found_items[] = [
                'title' => $text,
                'link' => $href,
                'category' => $cat
            ];
        }
    }
    
    // Return unique items (by title)
    return array_unique($found_items, SORT_REGULAR);
}

function scan_and_draft($source_id, $pdo) {
    // 1. Get Source URL
    $stmt = $pdo->prepare("SELECT * FROM sources WHERE id = ?");
    $stmt->execute([$source_id]);
    $source = $stmt->fetch();
    
    if (!$source) return ["status" => "error", "message" => "Source not found"];

    echo "Scanning Real Website: " . $source['url'] . "...\n";
    
    // 2. Fetch Real Content
    $response = fetch_real_url($source['url']);
    if ($response['status'] === 'error') {
        return ["status" => "error", "message" => "Failed to fetch: " . $response['message']];
    }
    
    // 3. Extract Items (The "AI" part)
    $items = extract_opportunities($response['content'], $source['url']);
    
    if (empty($items)) {
        return ["status" => "success", "message" => "No relevant updates found."];
    }
    
    $draft_count = 0;
    
    // 4. Save Top 3 valid items as Drafts (to avoid spamming DB in demo)
    foreach (array_slice($items, 0, 3) as $item) {
        // Check duplicate
        $check = $pdo->prepare("SELECT id FROM posts WHERE title = ?");
        $check->execute([$item['title']]);
        if ($check->rowCount() > 0) continue;
        
        // Insert
        $stmt = $pdo->prepare("INSERT INTO posts (source_id, title, short_intro, important_dates, vacancy_info, eligibility, official_link, category, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'draft')");
        
        $stmt->execute([
            $source['id'],
            $item['title'],
            "Auto-detected update from " . $source['name'],
            "Date found: " . date('Y-m-d'),
            "Check official link for details",
            "Refer to notification",
            $item['link'],
            $item['category']
        ]);
        $draft_count++;
    }
    
    return ["status" => "success", "message" => "Created $draft_count new drafts from " . $source['name']];
}
?>
