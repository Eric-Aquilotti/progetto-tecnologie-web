<?php
require_once __DIR__ . '/../includes/matcher.php';

function runTest($name, $lost, $found, $expectedRangeMin, $expectedRangeMax)
{
    echo "Test Case: $name\n";
    $score = calculateMatchScore($lost, $found);

    // Visual indicator
    if ($score >= $expectedRangeMin && $score <= $expectedRangeMax) {
        echo "  [PASS] Score: $score% (Expected: $expectedRangeMin-$expectedRangeMax%)\n";
    } else {
        echo "  [FAIL] Score: $score% (Expected: $expectedRangeMin-$expectedRangeMax%)\n";
    }
    echo "--------------------------------------------------\n";
}

echo "Running Comprehensive Matcher Tests (Weights: Date=20, Loc=20, Desc=60)...\n\n";

// 1. Perfect Match
runTest(
    "Perfect Match",
    ['date_lost' => '2023-01-01 12:00:00', 'location_lost' => 'Aula Magna', 'description' => 'iPhone 13 Red'],
    ['date_found' => '2023-01-01 13:00:00', 'location_found' => 'Aula Magna', 'description' => 'iPhone 13 Red'],
    100,
    100
);

// 2. Date Boundaries
// Same day (BONUS=20) + Loc(20) + Desc(60) = 100
runTest(
    "Date: Same Day",
    ['date_lost' => '2023-01-01 10:00:00', 'location_lost' => 'A', 'description' => 'A'],
    ['date_found' => '2023-01-01 20:00:00', 'location_found' => 'A', 'description' => 'A'],
    100,
    100
);

// 2 days later (BONUS=10) -> Score 90
runTest(
    "Date: 2 Days Later",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'A'],
    ['date_found' => '2023-01-03', 'location_found' => 'A', 'description' => 'A'],
    90,
    90
);

// 5 days later (BONUS=5) -> Score 85
runTest(
    "Date: 5 Days Later",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'A'],
    ['date_found' => '2023-01-06', 'location_found' => 'A', 'description' => 'A'],
    85,
    85
);

// 2 weeks later (No Bonus=0) -> Score 80
runTest(
    "Date: 2 Weeks Later",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'A'],
    ['date_found' => '2023-01-15', 'location_found' => 'A', 'description' => 'A'],
    80,
    80
);

// Found BEFORE Lost (Penalty=-10) -> Score 70
runTest(
    "Date: Found Before Lost",
    ['date_lost' => '2023-01-05', 'location_lost' => 'A', 'description' => 'A'],
    ['date_found' => '2023-01-01', 'location_found' => 'A', 'description' => 'A'],
    70,
    70
);


// 3. Location Matching
// Partial substring match (Score 20)
runTest(
    "Location: Substring",
    ['date_lost' => '2023-01-01', 'location_lost' => 'Bibliote', 'description' => 'A'],
    ['date_found' => '2023-01-01', 'location_found' => 'Biblioteca Centrale', 'description' => 'A'],
    100,
    100
);

// Levenshtein Typo (Slight penalty on location)
// "Attrio" vs "Atrio". Ratio 0.83 * 20 = 16.6.
// Total: 20 + 16 + 60 = 96
runTest(
    "Location: Typo (Attrio vs Atrio)",
    ['date_lost' => '2023-01-01', 'location_lost' => 'Attrio', 'description' => 'A'],
    ['date_found' => '2023-01-01', 'location_found' => 'Atrio', 'description' => 'A'],
    96,
    97
);

// Totally different location -> Score 80 (20 Date + 60 Desc + 0 Loc)
runTest(
    "Location: Mismatch",
    ['date_lost' => '2023-01-01', 'location_lost' => 'Bar', 'description' => 'A'],
    ['date_found' => '2023-01-01', 'location_found' => 'Aula', 'description' => 'A'],
    80,
    80
);


// 4. Description Matching
// "Blue Wallet" vs "Red Wallet" -> "wallet" matches (1 of 2 tokens). 50% overlap -> 30 pts.
// Total: 20 (Date) + 20 (Loc) + 30 (Desc) = 70
runTest(
    "Description: Partial Match",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'Blue Wallet'],
    ['date_found' => '2023-01-01', 'location_found' => 'A', 'description' => 'Red Wallet'],
    70,
    70
);

// "Keys" vs "Umbrella" -> 0 overlap -> 0 pts
// Total: 20 + 20 + 0 = 40
runTest(
    "Description: No Match",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'Keys'],
    ['date_found' => '2023-01-01', 'location_found' => 'A', 'description' => 'Umbrella'],
    40,
    40
);

// Case insensitive check
runTest(
    "Description: Case Insensitive",
    ['date_lost' => '2023-01-01', 'location_lost' => 'A', 'description' => 'KEYS'],
    ['date_found' => '2023-01-01', 'location_found' => 'A', 'description' => 'keys'],
    100,
    100
);

echo "Tests Complete.\n";
?>