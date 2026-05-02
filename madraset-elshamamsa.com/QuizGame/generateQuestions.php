<?php

// Constants
$nbAnswers = 4;
$bonusBase = 100;
$timeBase = 6;
$countChars = 20;

$queryParameter = "All";
if (isset($_GET['q'])) {
    $queryParameter = $_GET['q'];
}

function spliStringWithLinebreak($strArg, $countChars)
{
        $strArg = str_replace("<br>",PHP_EOL,$strArg);

        // divide into words
        $elements = explode(" ", $strArg);

        // loop on the number of words
        $currentLength = 0;
        $retStr = "";
        $nbWords = count($elements);
        for ($i = 0; $i < $nbWords; $i++)
        {
                if (($currentLength == 0) || ($currentLength + mb_strlen($elements[$i]) < $countChars))
                {
                        $retStr = $retStr . " " . $elements[$i];
                        $currentLength += mb_strlen($elements[$i]) + 1;
                }
                else
                {
                        $retStr = $retStr . PHP_EOL . $elements[$i];
                        $currentLength = mb_strlen($elements[$i]);
                }
                //echo $elements[$i] . '-' . $currentLength . "<br />";
        }
        return $retStr;
}

$str = '<?xml version="1.0" encoding="UTF-8"?>
<data-set xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">';

// Database authentication file
include($_SERVER['DOCUMENT_ROOT'].'/php/Config.php');

// Read all questions
/*
•	1: Ebty
•	2: 3ahd adim
•	3: 3ahd gedid
•	4: Al7an
•	5: Tari5 kenisa
•	6: Ma3lomat 3amma
•	7: Taqs
•	8: 3aqida
*/
if ($queryParameter == "All")
        $sql = "SELECT * FROM Questions" ;
else if ($queryParameter == "Bible")
        $sql = "SELECT * FROM Questions WHERE Category IN (2,3)" ;
else if ($queryParameter == "Info")
        $sql = "SELECT * FROM Questions WHERE Category IN (5,6,8)" ;
else
        $sql = "SELECT * FROM Questions WHERE Category = $queryParameter" ;
$result = mysqli_query($db,$sql);

$i = 0;
// output data of each row
while($row = $result->fetch_assoc())
{
    $i++;
    $bonus = $bonusBase * $row["Difficulty"];
    $time = $timeBase + ($row["Difficulty"] * 2);

    $str = $str. '
      <record>';
    $str = $str. '
            <Question>'.trim(spliStringWithLinebreak($row["Question"], $countChars)).'</Question>';
    $str = $str. '
            <Image></Image>';
    $str = $str. '
            <Video></Video>';
    $str = $str. '
            <Answers>';
    $correctAnswer = $row["CorrectAnswer"];
    for ($counter = 1; $counter <= $nbAnswers; $counter++) // 4 is the number of answers
    {
        if ($correctAnswer == $counter)
            $correct = "true";
        else
            $correct = "false";
        $str = $str. '
                <Answer correct="'.$correct.'">'.trim(spliStringWithLinebreak($row["Answer".$counter], $countChars)).'</Answer>';
    }
    $str = $str. '
            </Answers>';
    if (!empty($row["Illustration"]))
    {
        $str = $str. '
            <Followup>'.trim(spliStringWithLinebreak($row["Illustration"], $countChars)).'</Followup>';
    }
    $str = $str. '
            <Bonus>'.$bonus.'</Bonus>';
    $str = $str. '
            <Time>'.$time.'</Time>';
    $str = $str. '
      </record>';
}

$str = $str. '
</data-set>';

$str = str_replace(PHP_EOL . PHP_EOL,PHP_EOL,$str);
$str = str_replace(PHP_EOL . PHP_EOL,PHP_EOL,$str);

if (file_put_contents("mcq".$queryParameter.".xml", $str))
    echo 'Copied '.$i.' questions successfully';
else
    echo 'Problem in writing file';
?>