<?php
   include("Config.php");
   
// get contents of a file into a string
		  $handle = fopen("../txt/QuestionOfTheDay/CurrentQuestion.txt", "r+") or die("Unable to open file!");
$contents =fread($handle, filesize("../txt/QuestionOfTheDay/CurrentQuestion.txt"));
   echo($contents );
   
        $sql = 'SELECT * FROM Questions WHERE ID = ?';
        $sqlParams = [$contents];
	 $sSQL= 'SET CHARACTER SET utf8'; 
     $result = mysqli_query($db,$sSQL);
     $result = db_query($db, $sql, $sqlParams);
      $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
      $active = $row['active'];
      
      $count = mysqli_num_rows($result);
      if($count != 1) {
      $sql = "SELECT * FROM Questions order by RAND() LIMIT 1";
	 $sSQL= 'SET CHARACTER SET utf8'; 
     $result = mysqli_query($db,$sSQL);
     $result = mysqli_query($db,$sql);
      $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
      $active = $row['active'];
      
      $count = mysqli_num_rows($result);
	  }
	  
      if($count == 1) {
		  $myfile = fopen("../txt/QuestionOfTheDay/Question.txt", "w") or die("Unable to open file!");
		  $txt = $row['Question'];
			fwrite($myfile, $txt);
			fclose($myfile);

		  $myfile = fopen("../txt/QuestionOfTheDay/Answer1.txt", "w") or die("Unable to open file!");
		  $txt = $row['Answer1'];
			fwrite($myfile, $txt);
			fclose($myfile);
		  $myfile = fopen("../txt/QuestionOfTheDay/Answer2.txt", "w") or die("Unable to open file!");
		  $txt = $row['Answer2'];
			fwrite($myfile, $txt);
			fclose($myfile);
		  $myfile = fopen("../txt/QuestionOfTheDay/Answer3.txt", "w") or die("Unable to open file!");
		  $txt = $row['Answer3'];
			fwrite($myfile, $txt);
			fclose($myfile);
		  $myfile = fopen("../txt/QuestionOfTheDay/Answer4.txt", "w") or die("Unable to open file!");
		  $txt = $row['Answer4'];
			fwrite($myfile, $txt);
			fclose($myfile);

		  $myfile = fopen("../txt/QuestionOfTheDay/CorrectAnswer.txt", "w") or die("Unable to open file!");
		  $txt = $row['CorrectAnswer'];
			fwrite($myfile, $txt);
			fclose($myfile);

		  $myfile = fopen("../txt/QuestionOfTheDay/Illustration.txt", "w") or die("Unable to open file!");
		  $txt = $row['Illustration'];
			fwrite($myfile, $txt);
			fclose($myfile);
			
		$sql = "UPDATE QuestionsAnswers SET hasAnswered = 0";
      mysqli_query($db,$sql);

			}
			
			fclose($handle);
		  $handle = fopen("../txt/QuestionOfTheDay/CurrentQuestion.txt", "w+") or die("Unable to open file!");
   			fwrite($handle, (int)$contents   + 1);
fclose($handle);

?>