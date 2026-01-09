<?php

// Define weighting constants
const WEIGHT_DATE = 20;
const WEIGHT_LOCATION = 20;
const WEIGHT_DESCRIPTION = 60;

// Penalty/Bonus constants
const BONUS_SAME_DAY = 20;
const BONUS_3_DAYS = 10;
const BONUS_1_WEEK = 5;
const PENALTY_DATE_MISMATCH = 10;

/**
 * Calculates a compatibility score between a lost item and a found item.
 * 
 * @param array $lost The lost item details (date_lost, location_lost, description).
 * @param array $found The found item details (date_found, location_found, description).
 * @return int Score between 0 and 100.
 */
function calculateMatchScore($lost, $found)
{
    $score = 0;

    // 1. DATE SCORE (Max WEIGHT_DATE)
    $lostDate = strtotime($lost['date_lost']);
    $foundDate = strtotime($found['date_found']);
    $diff = $foundDate - $lostDate; // Seconds difference
    $daysDiff = $diff / (60 * 60 * 24);

    if ($daysDiff >= 0 && $daysDiff <= 1) {
        $score += BONUS_SAME_DAY;
    } elseif ($daysDiff > 1 && $daysDiff <= 3) {
        $score += BONUS_3_DAYS;
    } elseif ($daysDiff > 3 && $daysDiff <= 7) {
        $score += BONUS_1_WEEK;
    } elseif ($daysDiff < 0) {
        $score -= PENALTY_DATE_MISMATCH;
    }

    // 2. LOCATION SCORE (Max WEIGHT_LOCATION)
    // Simple Levenshtein ratio or substring check
    $loc1 = strtolower($lost['location_lost']);
    $loc2 = strtolower($found['location_found']);

    if (strpos($loc1, $loc2) !== false || strpos($loc2, $loc1) !== false) {
        $score += WEIGHT_LOCATION;
    } else {
        $lev = levenshtein($loc1, $loc2);
        $maxLen = max(strlen($loc1), strlen($loc2));
        if ($maxLen > 0) {
            $ratio = 1 - ($lev / $maxLen);
            $score += WEIGHT_LOCATION * $ratio;
        }
    }

    // 3. DESCRIPTION SCORE (Max WEIGHT_DESCRIPTION)
    // Token overlap
    $tokens1 = array_unique(str_word_count(strtolower($lost['description']), 1));
    $tokens2 = array_unique(str_word_count(strtolower($found['description']), 1));
    $intersection = array_intersect($tokens1, $tokens2);
    $count1 = count($tokens1);
    $count2 = count($tokens2);

    if ($count1 > 0 && $count2 > 0) {
        $overlap = count($intersection) / max($count1, $count2);
        $score += WEIGHT_DESCRIPTION * $overlap;
    }

    return min(100, max(0, round($score)));
}
?>