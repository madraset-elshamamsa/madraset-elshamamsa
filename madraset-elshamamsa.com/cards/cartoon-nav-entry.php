<?php
$showLibBadge = $showLibBadge ?? false;

echo '
        <div class="col py-3 px-3 card" style="max-width: 400px;">';
if ($showLibBadge == true)
    echo '<span class="badge bg-cartoon-dark h2 mx-auto">#كارتون</span>';
echo '
                                <div class="rounded text-center position-relative">';
if ($rowEntry["gifVideoURL"] != "")
    $gifVideoPath = "https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/" . $rowEntry["gifVideoURL"];
else
    $gifVideoPath = "";

if ($gifVideoPath != "") {
    echo '
                                            <video autoplay playsinline muted loop poster="' . $rowEntry["posterURL"] . '" class="img-fluid card-img-top">
                                                <source src="' . $gifVideoPath . '" type="video/mp4">
                                            </video>
                                        ';
} else {
    echo '<img data-lazysrc="' . $rowEntry["posterURL"] . '" class="img-fluid card-img-top" alt="">';
}
echo '
                                    <div class="shape shape-bottom shape-fluid-x svg-shim text-white">
                                        <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0 48h2880V0h-720C1442.5 52 720 0 720 0H0v48z" fill="currentColor"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card-body">';
if ($rowEntry["Shahed"] != "")
    echo '                          <span class="badge badge-pill bg-cartoon-dark h6">📖 ' . $rowEntry["Shahed"] . '</span>';
echo '                              <h5 class="card-title">' . $rowEntry["CartoonTitle"] . '</h5>';
echo '
                                    <p class="card-text">' . $rowEntry["CartoonSummary"] . '</p>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-warning bg-cartoon-light bg-gradient btn-rounded btn-lg btn-block lift-landkit" href="' . $rowEntry["URL"] . '">التفاصيل</a>
                                </div>
                            </div>
                ';
?>