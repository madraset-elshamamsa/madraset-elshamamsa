<?php
if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
?>

<!-- Parse audio field -->
<!-- Format:
{
    "Type": "audio",
    "Members":
    [
        {
            "PlayerURL": "https://dl.dropbox.com/s/brkxnc85v5z58n0/Wa3zet5aregElMa7allah.mp3",
            "DownloadURL": "https://www.dropbox.com/s/brkxnc85v5z58n0/Wa3zet5aregElMa7allah.mp3?dl=1",
            "ServerFile": "2019-1-Wa3zet5aregElMa7allah",
            "RenameString": "وعظة_خارج_المحلة_د_كميل_2019.mp3",
            "Description": "وعظة خارج المحلة (عن صراع الشر و الخير) من قداس جمعة ختام الصوم بكنيسة العدرا الدقي 2019 لدكتور كميل",
            "SoundCloud": "Yes"
        }
    ]
}
OR
{
    "Type": "video",
    "Members":
    [
        {
            "PlayerURL": "https://www.youtube.com/embed/nn4X81hX9Zg?rel=0&amp;showinfo=0",
            "Description": "وعظة بين الأعمدة (عن سقوط شمشون و توبته) من برنامج فتح كلام لأستاذ عادل ألفونس",
            "SoundCloud": "Yes"
        }
    ]
}
OR
{
    "Type": "SoundCloud",
    "Members": [
        {
            "TrackId": "2004236767",
            "Description": "وعظة أنا هو الكرمة الحقيقية - نهضة العدرا 2018 - أبونا داود لمعي",
            "Title": "nahda2018-abonadawod"
        }
    ]
}
-->


<div class="container card p-0 my-3 d-print-none">
    <div class="accordion mb-3" id="audioSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingAudioSection">
                <button data-mdb-collapse-init class="accordion-button bg-danger" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseAudioSection" aria-expanded="true"
                    aria-controls="collapseAudioSection">
                    <i class="fas fa-headphones me-2"></i>
                    سماع الوعظة
                </button>
            </h2>
            <div id="collapseAudioSection" class="accordion-collapse collapse show"
                aria-labelledby="headingAudioSection" data-mdb-parent="#audioSection">
                <div class="accordion-body">
                    <!--<p>
                        <i class="fas fa-lightbulb amber-text me-2"></i>
                        الموضوع: 
                        <?php echo $articleData["Summary"]; ?>
                    </p>-->

                    <?php

                    $audioObject = json_decode($articleData["Media"]);
                    if ($audioObject->{'Type'} == "audio") {
                        for ($loopCounter = 0; $loopCounter < sizeof($audioObject->{'Members'}); $loopCounter++) {
                            $desc       = $audioObject->{'Members'}[$loopCounter]->{'Description'};
                            $serverFile = $audioObject->{'Members'}[$loopCounter]->{'ServerFile'};
                            $renameStr  = $audioObject->{'Members'}[$loopCounter]->{'RenameString'};
                            $fileExt    = strtolower(pathinfo($renameStr, PATHINFO_EXTENSION));
                            $mimeType   = ($fileExt === 'm4a') ? 'audio/mp4' : 'audio/mpeg';
                            $urlExt     = ($fileExt === 'm4a') ? 'mp4' : $fileExt;
                            $audioSrc   = 'https://assets.madraset-elshamamsa.com/audio/wa3zat/' . $serverFile . '?t=.' . $urlExt;
                            $downloadHref = '/php/download-audio.php?file=' . urlencode($serverFile) . '&rename=' . urlencode($renameStr) . '&folder=wa3zat';

                            $title    = $articleData["Wa3zaTitle"] ?? '';
                            $subtitle = "وعظة";

                            // Full-width recording row: label | actions
                            echo '
                            <div class="la7n-recording-row alert border border-secondary">
                                <!-- Hidden audio element (no controls) -->
                                <audio id="wa3za-audio-' . $loopCounter . '"
                                       preload="metadata"
                                       playsinline
                                       class="la7n-audio"
                                       onplaying="incrementListenCounter();">
                                    <source src="' . $audioSrc . '" type="' . $mimeType . '">
                                </audio>

                                <!-- Label (top row on mobile) -->
                                <div class="la7n-recording-label text-dark">
                                    <i class="fas fa-microphone"></i>
                                    <span>' . ($desc ?: 'تسجيل الوعظة') . '</span>
                                </div>

                                <!-- Action buttons (bottom row on mobile) -->
                                <div class="la7n-recording-actions">
                                    <button class="la7n-play-btn"
                                            data-audio-id="wa3za-audio-' . $loopCounter . '"
                                            data-btn-index="' . $loopCounter . '"
                                            data-title="' . htmlspecialchars($title, ENT_QUOTES) . '"
                                            data-subtitle="' . htmlspecialchars($subtitle, ENT_QUOTES) . '"
                                            onclick="la7nPlayerLoad(this)">
                                        <span class="la7n-play-btn-icon"><i class="fas fa-play"></i></span>
                                        <span>استماع</span>
                                    </button>
                                    <a class="btn btn-outline-secondary"
                                       href="' . $downloadHref . '"
                                       download="' . htmlspecialchars($renameStr, ENT_QUOTES) . '"
                                       aria-label="تحميل الوعظة">
                                        <i class="fas fa-download me-1"></i> تنزيل
                                    </a>
                                </div>
                            </div>
                            ';

                            if ($audioObject->{'Members'}[$loopCounter]->{'SoundCloud'} == "Yes") {
                                $catFileName = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
                                $ext = pathinfo($catFileName, PATHINFO_EXTENSION);
                                $catName = strtolower(basename($catFileName, "." . $ext));
                                echo '
                                    <!-- Start Promo Section -->
                                    <div class="alert alert-warning container text-large text-center rounded" role="alert">
                                        <i class="fab fa-soundcloud fa-lg me-2"></i>
                                        تقدر تسمع الوعظة على
                                        <a href="https://soundcloud.com/shamamsa-mef/' . $catName . '" class="alert-link">
                                            قناة المدرسة على SoundCloud
                                        </a>
                                    </div>
                                    <!-- End Promo Section -->';
                            }
                        }
                    } else if ($audioObject->{'Type'} == "SoundCloud") {
                        for ($loopCounter = 0; $loopCounter < sizeof($audioObject->{'Members'}); $loopCounter++) {

                            echo '
                            <iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay"
                                src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/'
                                . $audioObject->{'Members'}[$loopCounter]->{'TrackId'} .
                                '&color=%23c0392b
                                &auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false"
                                title="' . $audioObject->{'Members'}[$loopCounter]->{'Title'} . '">
                            </iframe>
                            <div style="font-size: 10px; color: #cccccc;line-break: anywhere;word-break: normal;
                                overflow: hidden;white-space: nowrap;text-overflow: ellipsis;
                                font-family: Interstate,Lucida Grande,Lucida Sans Unicode,Lucida Sans,Garuda,Verdana,Tahoma,sans-serif;font-weight: 100;">
                                <a href="https://soundcloud.com/shamamsa-mef" title="مدرسة الشمامسة" target="_blank"
                                    style="color: #cccccc; text-decoration: none;">مدرسة الشمامسة
                                </a>
                                ·
                                <a href="https://soundcloud.com/shamamsa-mef/' . $audioObject->{'Members'}[$loopCounter]->{'Title'} . '"
                                    title="' . $audioObject->{'Members'}[$loopCounter]->{'Description'} . '" target="_blank"
                                    style="color: #cccccc; text-decoration: none;">' . $audioObject->{'Members'}[$loopCounter]->{'Description'} . '
                                </a>
                            </div>';
                        }

                    } else // Video
                    {
                        for ($loopCounter = 0; $loopCounter < sizeof($audioObject->{'Members'}); $loopCounter++) {
                            echo '<p class="my-1"><i class="fas fa-video me-2 text-secondary small"></i>' .
                                $audioObject->{'Members'}[$loopCounter]->{'Description'} . '</p>';
                            echo '
                <div class="ratio ratio-16x9 d-print-none my-3">
                    <iframe src="' . $audioObject->{'Members'}[$loopCounter]->{'PlayerURL'} . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    <div id="videoMask" class="mask waves-effect waves-light rgba-white-slight" onclick="incrementListenCounterAndHide();"></div>
                </div>';

                            if ($audioObject->{'Members'}[$loopCounter]->{'SoundCloud'} == "Yes") {
                                $catFileName = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
                                $ext = pathinfo($catFileName, PATHINFO_EXTENSION);
                                $catName = basename($catFileName, "." . $ext);
                                $catName = strtolower($catName);
                                echo '
                        <!-- Start Promo Section -->
                        <div class="alert alert-warning container text-large text-center rounded" role="alert">
                            <i class="fab fa-soundcloud fa-lg me-2"></i>
                            تقدر تسمع الوعظة على
                            <a href="https://soundcloud.com/shamamsa-mef/' . $catName . '" class="alert-link">
                                قناة المدرسة على SoundCloud
                            </a>
                        </div>
                        <!-- End Promo Section -->';
                            }

                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════════
     Global Sticky Audio Player (Spotify-style fixed bottom bar)
     ════════════════════════════════════════════════════════════ -->
<div id="la7n-global-player" role="region" aria-label="مشغل الوعظات">
    <div class="la7n-player-row">

        <!-- Right (RTL): Track info -->
        <div class="la7n-player-info">
            <span class="la7n-player-title" id="la7n-player-title">—</span>
            <span class="la7n-player-subtitle" id="la7n-player-subtitle"></span>
        </div>

        <!-- Center: Controls + Progress -->
        <div class="la7n-player-center">
            <div class="la7n-player-controls">
                <!-- Skip back 10s -->
                <button class="la7n-player-btn" id="la7n-skip-back" title="10 ثواني للخلف" aria-label="10 ثواني للخلف">
                    <i class="fas fa-rotate-left"></i>
                    <span class="la7n-skip-label">10s</span>
                </button>

                <!-- Play / Pause -->
                <button class="la7n-player-btn play-pause-btn" id="la7n-play-pause" aria-label="تشغيل / إيقاف">
                    <i class="fas fa-play"></i>
                </button>

                <!-- Skip forward 10s -->
                <button class="la7n-player-btn" id="la7n-skip-fwd" title="10 ثواني للأمام" aria-label="10 ثواني للأمام">
                    <i class="fas fa-rotate-right"></i>
                    <span class="la7n-skip-label">10s</span>
                </button>
            </div>

            <!-- Progress -->
            <div class="la7n-player-progress-row">
                <span class="la7n-time" id="la7n-current-time">0:00</span>
                <input type="range" class="la7n-progress-range" id="la7n-progress"
                       min="0" max="100" value="0" step="0.1" aria-label="شريط التقدم">
                <span class="la7n-time" id="la7n-duration">0:00</span>
            </div>
        </div>

        <!-- Left (RTL): Speed + Close -->
        <div class="la7n-player-right">
            <button class="la7n-player-btn" id="la7n-player-close" title="إغلاق" aria-label="إغلاق المشغل">
                <i class="fas fa-times"></i>
            </button>
            <select class="la7n-speed-select" id="la7n-speed" aria-label="سرعة التشغيل">
                <option value="0.5">0.5×</option>
                <option value="0.75">0.75×</option>
                <option value="1" selected>1×</option>
                <option value="1.25">1.25×</option>
            </select>
        </div>
    </div>
</div>