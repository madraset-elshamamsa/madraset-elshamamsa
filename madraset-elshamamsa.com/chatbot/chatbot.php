<?php

/*** Constants ***/
// Decision logic ... Default: display output
//$actionsArray = array(50 => "AllowUserInput");

/*** Input ***/
// 1) User input
$userMessage = $_POST['userMessage'];
$userChoiceId = $_POST['userChoiceId'];
$jsState = $_POST['currentState'];

// 2) State
// Check if there is a session in progress
if (!isset($_COOKIE["ChatbotState"]) || is_null($_COOKIE["ChatbotState"])) {
    if ($jsState > 0)
        $ChatbotState = $jsState;
    else
        $ChatbotState = 0;
} else // there is a session in progress
{
    $ChatbotState = $_COOKIE["ChatbotState"];
}

/*** Logic ***/
$nextUrl = "";

if ($userChoiceId == -2)
    $ChatbotState = 0; // -2 = Go back to main menu
else {
    if ($ChatbotState == 0) // Intro state
    {
        if ($userChoiceId == 0)
            $ChatbotState = 0; // initial state with no user action yet
        else if ($userChoiceId == 1)
            $ChatbotState = 1; // Intro State => Site Guide State
    } else if ($ChatbotState == 1) // Site Guide State
    {
        if ($userChoiceId == 1)
            $ChatbotState = 11; // Site Guide State => Al7an State
        else if ($userChoiceId == 2)
            $ChatbotState = 12;
        else if ($userChoiceId == 3)
            $ChatbotState = 13;
        else if ($userChoiceId == 4)
            $ChatbotState = 14;
        else if ($userChoiceId == 5)
            $ChatbotState = 15;
    } else if ($ChatbotState == 11) // Al7an State
    {
        if ($userChoiceId == 1) // Site Guide State => Al7an State
        {
            $ChatbotState = 111;
            $nextUrl = "https://madraset-elshamamsa.com/al7an/";
        } else if ($userChoiceId == 2) // Site Guide State => Al7an State
        {
            $ChatbotState = 112;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Al7an.php";
        }
    } else if ($ChatbotState == 12) // Al7an State
    {
        if ($userChoiceId == 1) // Site Guide State => Al7an State
        {
            $ChatbotState = 121;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Taqs.php";
        } else if ($userChoiceId == 2) // Site Guide State => Al7an State
        {
            $ChatbotState = 122;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Coptic.php";
        } else if ($userChoiceId == 3) // Site Guide State => Al7an State
        {
            $ChatbotState = 123;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Tari5Kenisa.php";
        }
    } else if ($ChatbotState == 13) // Al7an State
    {
        if ($userChoiceId == 1) // Site Guide State => Al7an State
        {
            $ChatbotState = 131;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/bibleSummary.php";
        } else if ($userChoiceId == 2) // Site Guide State => Al7an State
        {
            $ChatbotState = 132;
            $nextUrl = "https://madraset-elshamamsa.com/verseOfTheDay.php";
        } else if ($userChoiceId == 3) // Site Guide State => Al7an State
        {
            $ChatbotState = 133;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Cartoon.php";
        }
    } else if ($ChatbotState == 14) // Al7an State
    {
        if ($userChoiceId == 1) // Site Guide State => Al7an State
        {
            $ChatbotState = 141;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Wa3zat.php";
        } else if ($userChoiceId == 2) // Site Guide State => Al7an State
        {
            $ChatbotState = 142;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/Mola5asat.php";
        } else if ($userChoiceId == 3) // Site Guide State => Al7an State
        {
            $ChatbotState = 143;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/General.php";
        } else if ($userChoiceId == 4) // Site Guide State => Al7an State
        {
            $ChatbotState = 144;
            $nextUrl = "https://madraset-elshamamsa.com/articles/html/AqwalAba2.php";
        }
    } else if ($ChatbotState == 31) {
        if ($userChoiceId == 1) // Site Guide State => Al7an State
        {
            $ChatbotState = 0;
            $nextUrl = "https://madraset-elshamamsa.com/login.php";
        } else if ($userChoiceId == 2) // Site Guide State => Al7an State
        {
            $ChatbotState = 0;
            $nextUrl = "https://madraset-elshamamsa.com/signup.php";
        }
    }
}

/*** Output ***/
// 1) Refresh Cookies with chatbot state for 6 hrs
setcookie(
    'ChatbotState',
    $ChatbotState,
    time() + (60 * 60 * 6),
    '/',
    '.madraset-elshamamsa.com'
);
/*setcookie(
    'ChatbotState',
    $ChatbotState,
    time() + (60 * 60 * 6),
    '/',
    'madraset-elshamamsa.com/al7an'
);*/

// 2) Print the output to the user
header('Content-Type: application/json');

$cdnBaseUrl = "https://assets.madraset-elshamamsa.com/content/chatbot/";
$chatbot_response = @file_get_contents($cdnBaseUrl . $ChatbotState . ".html?v=2");

// If file doesn't exist or fetch fails, fallback to state 0
if ($chatbot_response === false) {
    $ChatbotState = 0;
    setcookie(
        'ChatbotState',
        $ChatbotState,
        time() + (60 * 60 * 6),
        '/',
        '.madraset-elshamamsa.com'
    );
    $chatbot_response = @file_get_contents($cdnBaseUrl . $ChatbotState . ".html?v=2");
}

print json_encode(array('message' => $chatbot_response, 'code' => 1, 'next_url' => $nextUrl, 'ChatbotState' => $ChatbotState));

exit();
?>