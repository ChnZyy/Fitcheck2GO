<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$style = isset($_GET['style']) ? strtolower($_GET['style']) : 'casual';

require_once 'db_config.php';

$user_id = $_SESSION["user_id"];

// Fetch items grouped by category
$categories = ['tops', 'bottoms', 'shoes', 'accessories'];
$items = ['tops' => [], 'bottoms' => [], 'shoes' => [], 'accessories' => []];

$sql = "SELECT id, name, category, color, image_path FROM clothing_items WHERE user_id = ? AND category = ?";
$stmt = $conn->prepare($sql);
foreach ($categories as $cat) {
    $stmt->bind_param("is", $user_id, $cat);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $items[$cat][] = $row;
    }
}
$stmt->close();

function isNeutral($color) {
    $neutrals = ['black','white','gray','grey','navy','beige','brown'];
    return in_array(strtolower($color), $neutrals);
}

function colorGroup($color) {
    $c = strtolower($color);
    if (isNeutral($c)) return 'neutral';
    $warm = ['red','orange','yellow','pink'];
    $cool = ['blue','green','purple','teal'];
    if (in_array($c, $warm)) return 'warm';
    if (in_array($c, $cool)) return 'cool';
    return 'neutral'; // fallback
}

function colorsAnalogousOrComplementary($a, $b) {
    $ga = colorGroup($a);
    $gb = colorGroup($b);
    if ($ga === 'neutral' || $gb === 'neutral') return true;
    // complementary: warm vs cool
    if (($ga === 'warm' && $gb === 'cool') || ($ga === 'cool' && $gb === 'warm')) return true;
    // analogous: same group
    if ($ga === $gb && $ga !== 'neutral') return true;
    return false;
}

function scoreOutfit($top, $bottom, $shoes, $style) {
    $score = 50;

    // Color harmony
    if (colorsAnalogousOrComplementary($top['color'], $bottom['color'])) $score += 20;
    if (isNeutral($top['color']) xor isNeutral($bottom['color'])) $score += 10; // one neutral, one accent
    if (isNeutral($shoes['color'])) $score += 10;

    // Style-specific scoring
    switch ($style) {
        case 'casual':
            // neutrals + one accent is great for casual
            $accentPieces = 0;
            if (!isNeutral($top['color'])) $accentPieces++;
            if (!isNeutral($bottom['color'])) $accentPieces++;
            if (!isNeutral($shoes['color'])) $accentPieces++;
            if ($accentPieces === 1) $score += 10;
            break;
            
        case 'formal':
        case 'oldmoney':
            // Formal outfits benefit from more neutrals
            $neutralCount = 0;
            if (isNeutral($top['color'])) $neutralCount++;
            if (isNeutral($bottom['color'])) $neutralCount++;
            if (isNeutral($shoes['color'])) $neutralCount++;
            $score += $neutralCount * 5;
            break;
            
        case 'business':
        case 'minimalist':
            // Business outfits prefer neutrals with maybe one accent
            if (isNeutral($top['color']) && isNeutral($bottom['color'])) $score += 15;
            if (isNeutral($shoes['color'])) $score += 5;
            break;
            
        case 'party':
        case 'glam':
        case 'y2k':
            // Party outfits can be more colorful
            $accentPieces = 0;
            if (!isNeutral($top['color'])) $accentPieces++;
            if (!isNeutral($bottom['color'])) $accentPieces++;
            if (!isNeutral($shoes['color'])) $accentPieces++;
            $score += $accentPieces * 5;
            break;
            
        case 'streetwear':
        case 'grunge':
        case 'indie':
            // These styles often have bold contrasts
            if (colorGroup($top['color']) !== colorGroup($bottom['color'])) $score += 15;
            break;
            
        case 'preppy':
        case 'athleisure':
            // These styles often have classic color combinations
            if (isNeutral($shoes['color'])) $score += 10;
            if (colorGroup($top['color']) === colorGroup($bottom['color'])) $score += 10;
            break;
            
        case 'cosplay':
            // Cosplay often has matching colors
            if (colorGroup($top['color']) === colorGroup($bottom['color'])) $score += 20;
            break;
    }

    // Penalty for too many accents in certain styles
    if (!in_array($style, ['party', 'glam', 'y2k', 'streetwear', 'grunge', 'indie', 'cosplay'])) {
        $accents = 0;
        if (!isNeutral($top['color'])) $accents++;
        if (!isNeutral($bottom['color'])) $accents++;
        if ($accents >= 2) $score -= 10;
    }

    return $score;
}

if (empty($items['tops']) || empty($items['bottoms']) || empty($items['shoes'])) {
    echo json_encode(["error" => "Add more wardrobe items (tops, bottoms, shoes) to get recommendations."]);
    exit;
}

// Build candidate outfits
$outfits = [];
foreach ($items['tops'] as $top) {
    foreach ($items['bottoms'] as $bottom) {
        foreach ($items['shoes'] as $shoes) {
            $score = scoreOutfit($top, $bottom, $shoes, $style);
            $outfit = [
                "score" => $score,
                "top" => $top,
                "bottom" => $bottom,
                "shoes" => $shoes,
                "style" => $style,
            ];
            
            // Add an accessory if available
            if (!empty($items['accessories'])) {
                // Just pick the first accessory for simplicity
                // In a real app, you'd want to score accessories too
                $outfit["accessories"] = $items['accessories'][0];
            }
            
            $outfits[] = $outfit;
            
            // Limit explosion
            if (count($outfits) > 200) break 2;
        }
    }
}

// Sort and pick top N
usort($outfits, function($a, $b) { return $b['score'] <=> $a['score']; });
$topN = array_slice($outfits, 0, 10);

echo json_encode([
    "style" => $style,
    "count" => count($topN),
    "outfits" => $topN
]);