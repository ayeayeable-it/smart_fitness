<?php
function sanitize_input($data) {
    return htmlspecialchars(trim(stripslashes($data)), ENT_QUOTES, 'UTF-8');
}

function calculate_bmi($height_cm, $weight_kg) {
    $height_cm = (float)$height_cm;
    $weight_kg = (float)$weight_kg;
    if ($height_cm <= 0 || $weight_kg <= 0) {
        return ['bmi' => 0, 'category' => 'Normal'];
    }
    $height_m = $height_cm / 100;
    $bmi = round($weight_kg / ($height_m * $height_m), 2);

    if ($bmi < 18.5) {
        $category = 'Underweight';
    } elseif ($bmi < 25) {
        $category = 'Normal';
    } elseif ($bmi < 30) {
        $category = 'Overweight';
    } else {
        $category = 'Obese';
    }
    return ['bmi' => $bmi, 'category' => $category];
}

function redirect_with_msg($url, $type, $msg) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    header("Location: " . $url);
    exit;
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $msg = htmlspecialchars($_SESSION['flash']['msg']);
        $classes = $type === 'success'
            ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
            : 'bg-rose-50 border-rose-200 text-rose-800';
        echo "<div class='mb-5 px-4 py-3 rounded-xl border text-sm font-medium {$classes}'>{$msg}</div>";
        unset($_SESSION['flash']);
    }
}

function format_goal_label($goal) {
    return ucwords(str_replace('_', ' ', $goal));
}
?>
