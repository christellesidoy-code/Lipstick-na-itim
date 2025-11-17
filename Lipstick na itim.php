<?php
// BASIC VARIABLES

$title = "Lipstick na Itim";
$artist = "Kyle Echarri"; 
$mood = "mysterious";

$verseCount = 3;
$repeatChorus = "2"; 


$totalSections = $verseCount + $repeatChorus; 

$lineLabel = "Chorus " . (1 + "1"); 


// NOUNS & VERBS ARRAYS extracted from lyrics
$nouns = [
    "dating", "puso", "tuwa", "lipstick", "ngiti",
    "ganda", "mata", "isip", "panaginip", "labi"
];

$verbs = [
    "nauutal", "makasalita", "nalulula", "tinatago",
    "kinukubli", "dumadaplis", "dinadalaw", "kumikislap"
];

// Frequently used word as variables
$n_lipstick = "lipstick na itim";
$v_hide = "tinatago";


// SONG SECTIONS AS ARRAYS

// Verse 1
$verse1 = [
    "Una pa lang iba na’ng {$nouns[0]} mo talaga",
    "{$verbs[0]} ako’t ‘di {$verbs[1]}",
    "{$verbs[2]} sa tayog mo",
    "Akala lang nila’y malamig kang sadya",
    "‘Di lang nila alam {$nouns[1]} mo ay balot sa {$nouns[2]}",
    ucfirst($v_hide) . " mo sa likod ng"
];

// Chorus
$chorus = [
    ucfirst($n_lipstick) . " oh, {$nouns[4]} mong kay dilim",
    "{$verbs[4]} ang {$nouns[5]}ng bumihag sa ’kin",
    "Sa {$n_lipstick} {$nouns[6]} nagniningning",
    "Na kahit itago mo’y {$verbs[7]} pa rin",
    "Sa {$n_lipstick}"
];

// Verse 2
$verse2 = [
    "Hanggang ngayo’y {$verbs[5]} ka sa {$nouns[7]}",
    "Maya't maya’y {$verbs[6]} sa {$nouns[8]}",
    "Ng mga {$nouns[9]} mong kinulayan ng"
];

// Verse 3
$verse3 = [
    "Habambuhay yata ‘kong mabibighani",
    "Sa mga mala-rosas mong labing",
    ucfirst($v_hide) . " mo sa likod ng"
];


// FUNCTION TO PRINT SECTION
function printSection($title, $lines) {
    echo "<h2>$title</h2>";
    foreach ($lines as $line) {
        echo "<p>$line</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $title; ?></title>

<style>
    body {
    font-family: "Poppins", Arial, sans-serif;
    background: linear-gradient(135deg,rgb(169, 123, 175), #fff8ff,rgb(194, 152, 207));
    background-attachment: fixed;
    color: #3a2c40;
    padding: 30px;
    line-height: 1.6;
}

/* Main Title */
h1 {
    text-align: center;
    font-size: 42px;
    color: #5a2975;
    text-shadow: 0 0 8px #ffe6ff;
    margin-bottom: 30px;
    animation: fadeIn 1s ease-out;
}

/* Section Titles */
h2 {
    color: #7a3da1;
    margin-top: 25px;
    margin-bottom: 10px;
    text-shadow: 0 0 4px #f3d0ff;
    font-size: 26px;
    text-align: center;
}

/* Meta Info */
.meta {
    font-size: 15px;
    margin-bottom: 25px;
    padding: 10px 15px;
    background: rgba(255, 255, 255, 0.5);
    border-left: 4px solid #d69cff;
    border-radius: 8px;
    backdrop-filter: blur(6px);
    color: #4b3a59;
}

/* Lyric Lines */
p {
    margin: 6px auto;
    padding: 10px 16px;
    background: rgba(255, 255, 255, 0.7);
    border-radius: 12px;
    animation: fadeInUp 0.5s ease;
    box-shadow: 0 1px 4px rgba(160, 100, 200, 0.15);
    text-align: center;
    max-width: 900px;
}

p:hover {
    background: rgba(255, 255, 255, 0.9);
    transform: scale(1.02);
    transition: 0.2s;
    box-shadow: 0 3px 8px rgba(160, 100, 200, 0.25);
}

/* Dividers */
hr {
    border: none;
    height: 2px;
    background: linear-gradient(to right, #c48aff, transparent);
    margin: 30px 0;
    box-shadow: 0 0 6px #e5c0ff;
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<h1><?php echo $title; ?></h1>
<p class="meta">
    Artist: <strong><?php echo $artist; ?></strong><br>
    Mood: <?php echo $mood; ?><br>
    Total Sections (type juggling result): <?php echo $totalSections; ?><br>
</p>

<hr>

<?php
printSection("Verse 1", $verse1);
printSection("Chorus", $chorus);
printSection("Verse 2", $verse2);

printSection($lineLabel, $chorus); // Uses type juggling result "Chorus 2"

printSection("Verse 3", $verse3);
printSection("Final Chorus", $chorus);
?>

</body>
</html>