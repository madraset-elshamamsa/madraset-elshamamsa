<!-- Modals -->
<?php include "../../Trophies/cartoon.html"; ?>

<script src="../../js/mdb.lite.min.js"></script>
<?php
    // Database authentication file
    include("../../php/Config.php");
if(!isset($_COOKIE["UserID"]) || is_null($_COOKIE["UserID"])){$toLikeInit = 1;}
else
{
                $userID = $_COOKIE["UserID"];

                $sql = "SELECT * FROM LikedCartoon WHERE UserID = ".$userID." AND CartoonID = ".$id;
                $result = mysqli_query($db,$sql);
                $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
                $count = mysqli_num_rows($result);		
                if($count > 0)
                {
                    $toLikeInit = 0;
                } else {
                    $toLikeInit = 1;

                }
}


?>

<script>
            var toLike = <?php echo $toLikeInit; ?>;
            window.addEventListener("load", loadLikeDiv, false);

function loadLikeDiv() {
                    var element = document.getElementById("likeFa");

if (toLike == 1)
{
                        document.getElementById("likedText").innerHTML = "مش Favourite";
                    }
else
{
                        document.getElementById("likedText").innerHTML = "Favourite";
                    element.classList.add("fa");
                    element.classList.remove("far");
}
}
// Like

        function likeCartoon()
        {
            formData = {
                "cartoonId"     : <?php echo $id; ?>,
                "toLike" : toLike
            };
            $.ajax({
                url : "../../php/likeCartoon.php",
                type: "POST",
                data : formData,
                success: function(data, textStatus, jqXHR)
                {
                    if (data.code == 4)
                    {
                        document.getElementById("likedText").innerHTML = "Favourite";
                        toastr.success(data.message);
                        toLike = 0;
                        $(data.responseTrophy).modal({show: true});
                    }
                    else if (data.code == 1)
                    {
                        document.getElementById("likedText").innerHTML = "Favourite";
                        toastr.success(data.message);
                        toLike = 0;
                    }
                    else if (data.code == 3)
                    {
                        toastr.info(data.message + "<br><a href=\"http://madraset-elshamamsa.com/login.php\">من هنا</a>");
                    }
                    else if (data.code == 2)
                    {
                        document.getElementById("likedText").innerHTML = "مش Favourite";
                        toastr.warning(data.message);
                        toLike = 1;
                    }
                    else if (data.code == 0)
                    {
                        toastr.error(data.message);
                    }
                    var element = document.getElementById("likeFa");
                    element.classList.toggle("fa");
                    element.classList.toggle("far");
                },
                error: function (jqXHR, textStatus, errorThrown)
                {
                    toastr.error(jqXHR);
                }
            });
        }

</script>