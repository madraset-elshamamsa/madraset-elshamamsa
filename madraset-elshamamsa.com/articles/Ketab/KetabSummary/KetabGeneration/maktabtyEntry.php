<?php
if ($row["toPublish"] > 0)
{
	echo '<div class="row">
		<div class="col-lg-4 mb-4 text-center">
			<img src="'.$row["imageURL"].'" class="img-fluid mx-auto" alt="">
		</div>
		<div class="col-lg-7">';
			$today = date("Y-m-d");
			$ketabDay = $row["publishDate"];
			$diff = strtotime($today) - strtotime($ketabDay);
			$years = floor($diff / (365*60*60*24));
			$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
			$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
			if ($days < 30 && $months == 0 && $years == 0) echo '<span class="badge badge-pill badge-info animated pulse infinite h6 mx-2"><i>جديد</i></span>';
			$tags = explode ("،", $row["Tags"]);
			for ($loopCounter = 0; $loopCounter < sizeof($tags); $loopCounter++)
			{
				echo'
				<a class="h6 teal-text pb-1" onclick="searchTable(\''.$tags[$loopCounter].'\');"><i class="fa fa-tag mx-1"></i><strong>'.$tags[$loopCounter].'</strong></a>';
			}
			echo'
			<h4 class="mb-4 font-weight-bold">'.$row["KetabTitle"].'</h4>
			<p class="lead text-center">'.$row["Summary"].'</p>';
			
			$authorsObject = json_decode($row["KetabAuthor"]);
			$authorsText = $authorsObject->{'author'};
			echo '
			<p class="indigo-text mb-1">
			<i class="fa fa-pen black-text mx-2"></i>
			<span class = "black-text">الكاتب: </span>
			';
			for ($loopCounter = 0; $loopCounter < sizeof($authorsText); $loopCounter++)
			{
				if ($loopCounter > 0) echo ' - ';
				echo'
				<a style="margin-right: 0px !important;" onclick="searchTable(\''.$authorsText[$loopCounter].'\');"><strong>'.$authorsText[$loopCounter].'</strong></a>';
			}
			echo '
			</p>';

			echo'
			<p class="amber-text mb-1">
			<i class="fa fa-lightbulb mx-2"></i>
			<span class = "black-text">نوع الكتاب:  </span>
			<a style="margin-right: 0px !important;" onclick="searchTable(\''.$row["Genre"].'\');"><strong>'.$row["Genre"].'</strong></a>
			</p>';

			$difficultyObject = json_decode($row["KetabLevel"]);
			$difficultyLevel = $difficultyObject->{'Level'};
			$difficultyComment = $difficultyObject->{'Comment'};
			$difficultyColor = "text-danger";
			if ($difficultyLevel === "سهل") $difficultyColor = "text-success";
			else if ($difficultyLevel === "متوسط") $difficultyColor = "text-info";
			echo'
			<p class = "mb-1">
			<i class="fa fa-star mx-2"></i>
			مستوى الصعوبة:
			<a class = "'.$difficultyColor.'" style="margin-right: 0px !important;" onclick="searchTable(\''.$difficultyLevel.'\');"><strong>'.$difficultyLevel.'</strong></a>
			 - 
			'.$difficultyComment.'
			</p>';

			echo'
			<p class="text-secondary mb-1">
			<i class="fa fa-language mx-2"></i>
			<span class = "black-text">لغة الكتاب:  </span>
			<a style="margin-right: 0px !important;" onclick="searchTable(\''.$row["KetabLanguage"].'\');"><strong>'.$row["KetabLanguage"].'</strong></a>
			</p>';

			echo'
			<p class="black-text mb-1">
			<i class="fa fa-calendar-alt mx-2"></i>
			تاريخ الإصدار
			'.$row["ReleaseDate"].'
			</p>';

			$shortOrLong = "طويل";
			if ($row["nbPages"] <= 150) $shortOrLong = "قصير";
			else if ($row["nbPages"] <= 300) $shortOrLong = "متوسط";
			echo'
			<p class = "text-info">
			📜
			<span class = "black-text">عدد الصفحات: </span>
			<a style="margin-right: 0px !important;" onclick="searchTable(\''.$shortOrLong.'\');"><strong>'.$shortOrLong.'</strong></a>
			 - 
			 <span class = "black-text">
			 '.$row["nbPages"].'
			صفحة
			</span>
			</p>';

			echo'
			<a class="btn btn-secondary btn-rounded waves-effect waves-light btn-lg btn-block" href="'.$row["KetabLink"].'" target="_blank">التفاصيل</a>
		</div>
	</div>';
}
?>