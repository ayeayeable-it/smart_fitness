<?php
// Gemini API Configuration
define('GEMINI_API_KEY', 'AIzaSyCZr1Q-rnPXyrzId_Z7moecSbm1XjIKuhA');
define('GEMINI_MODEL', 'gemini-2.5-flash');

/**
 * Call Gemini API to get personalized exercise recommendations in JSON format.
 * Returns null if API key is missing, network fails, or response is invalid (safe fallback).
 */
function call_gemini_recommendations($bmi_value, $bmi_category, $goal_type, $activity_level, $weight_kg, $available_exercises) {
    if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '' || GEMINI_API_KEY === 'YOUR_GEMINI_API_KEY_HERE') {
        return null;
    }

    if (!function_exists('curl_init')) {
        return null;
    }

    $exercise_names = array_column($available_exercises, 'name');
    $exercise_list_text = implode(', ', $exercise_names);

    $prompt = "You are a certified fitness coach. Based on the user profile below, select the 6 most suitable exercises ONLY from this exact list: [{$exercise_list_text}].
User profile:
- BMI: {$bmi_value} ({$bmi_category})
- Weight: {$weight_kg} kg
- Goal: {$goal_type}
- Activity Level: {$activity_level}

Respond ONLY in valid JSON (no markdown code fences) with this exact structure:
{
  \"advice\": [\"short practical tip 1\", \"short practical tip 2\", \"short practical tip 3\"],
  \"exercises\": [
    {\"name\": \"exact name from list\", \"sets\": 3, \"reps\": 12, \"duration_min\": 20}
  ]
}";

    $url = "https://generativelanguage.googleapis.com/v1beta/models/" . GEMINI_MODEL . ":generateContent?key=" . urlencode(GEMINI_API_KEY);

    $payload = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.4,
            "responseMimeType" => "application/json"
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 12,
        CURLOPT_CONNECTTIMEOUT => 6
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $http_code !== 200) {
        return null;
    }

    $decoded = json_decode($response, true);
    $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (!$text) {
        return null;
    }

    // Clean accidental markdown wrappers if any
    $text = trim(preg_replace('/^```(?:json)?|```$/m', '', $text));
    $ai_data = json_decode($text, true);

    if (!is_array($ai_data) || empty($ai_data['exercises'])) {
        return null;
    }

    return $ai_data;
}

/**
 * Fallback rule-based recommendations (runs automatically if Gemini API fails or has no key)
 */
function get_rule_based_recommendations($conn, $bmi_category, $goal_type, $activity_level = 'moderate', $limit = 6) {
    $limit = (int)$limit;
    $goal_esc = mysqli_real_escape_string($conn, $goal_type);
    $level_esc = mysqli_real_escape_string($conn, $activity_level);

    if ($bmi_category === 'Obese') {
        $allowed_diff = "'beginner'";
    } elseif ($bmi_category === 'Underweight') {
        $allowed_diff = "'beginner', 'intermediate'";
    } else {
        $allowed_diff = "'beginner', 'intermediate', 'advanced'";
    }

    $preferred_diff = ($level_esc === 'sedentary' || $level_esc === 'light') ? 'beginner' : (($level_esc === 'active') ? 'advanced' : 'intermediate');

    $sql = "SELECT *,
            (
                (CASE WHEN target_goal = '$goal_esc' THEN 50 ELSE 0 END) +
                (CASE WHEN difficulty = '$preferred_diff' THEN 25 ELSE 10 END)
            ) AS match_score
            FROM exercises
            WHERE difficulty IN ($allowed_diff)
            ORDER BY match_score DESC, RAND()
            LIMIT $limit";

    $result = mysqli_query($conn, $sql);
    $exercises = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $exercises[] = $row;
        }
    }
    return $exercises;
}

/**
 * Main function called by bmi_ai.php & workout_handler.php
 * Automatically uses Gemini AI first, and falls back to rule-based if unavailable.
 */
function get_ai_recommended_exercises($conn, $bmi_category, $goal_type, $activity_level = 'moderate', $bmi_value = 22.0, $weight_kg = 65.0) {
    // Load all exercises from DB to send to Gemini
    $all_res = mysqli_query($conn, "SELECT * FROM exercises");
    $all_exercises = [];
    $by_name = [];
    if ($all_res) {
        while ($row = mysqli_fetch_assoc($all_res)) {
            $all_exercises[] = $row;
            $by_name[strtolower(trim($row['name']))] = $row;
        }
    }

    $gemini = call_gemini_recommendations($bmi_value, $bmi_category, $goal_type, $activity_level, $weight_kg, $all_exercises);

    if ($gemini && !empty($gemini['exercises'])) {
        $matched = [];
        foreach ($gemini['exercises'] as $item) {
            $key = strtolower(trim($item['name'] ?? ''));
            if (isset($by_name[$key])) {
                $row = $by_name[$key];
                $row['ai_sets'] = (int)($item['sets'] ?? 3);
                $row['ai_reps'] = (int)($item['reps'] ?? 12);
                $row['ai_duration'] = (int)($item['duration_min'] ?? 20);
                $row['source'] = 'gemini';
                $matched[] = $row;
            }
        }
        if (!empty($matched)) {
            // Store AI advice in session temporarily for bmi_ai.php
            if (session_status() === PHP_SESSION_ACTIVE && !empty($gemini['advice'])) {
                $_SESSION['last_ai_advice'] = $gemini['advice'];
            }
            return $matched;
        }
    }

    return get_rule_based_recommendations($conn, $bmi_category, $goal_type, $activity_level, 6);
}

function get_ai_advice_summary($bmi_category, $goal_type, $activity_level) {
    if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['last_ai_advice'])) {
        $tips = $_SESSION['last_ai_advice'];
        unset($_SESSION['last_ai_advice']);
        return $tips;
    }

    $advice = [];
    if ($bmi_category === 'Underweight') {
        $advice[] = "Your BMI suggests focusing on progressive strength training and adequate protein intake.";
    } elseif ($bmi_category === 'Normal') {
        $advice[] = "Great baseline! Mix strength, cardio, and mobility sessions to reach your target.";
    } elseif ($bmi_category === 'Overweight') {
        $advice[] = "Pair low-to-moderate impact cardio with full-body resistance training 3-4 times per week.";
    } else {
        $advice[] = "Start with joint-friendly, low-impact movements and build consistency gradually.";
    }

    $goal_notes = [
        'weight_loss' => "Aim for a modest calorie deficit and 150-200 minutes of active movement per week.",
        'muscle_gain' => "Prioritize compound resistance exercises, 7-8 hours of sleep, and progressive overload.",
        'endurance' => "Gradually increase workout duration and keep rest intervals short.",
        'flexibility' => "Include 10-15 minutes of dynamic warm-ups and static stretching daily.",
        'general_fitness' => "Balance 2 strength days, 2 cardio days, and 1 mobility session each week."
    ];
    if (isset($goal_notes[$goal_type])) {
        $advice[] = $goal_notes[$goal_type];
    }

    return $advice;
}
?>
