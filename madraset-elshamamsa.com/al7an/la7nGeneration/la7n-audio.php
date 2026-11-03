<!-- Audio player + download button -->
<?php
// If the data of the la7n is not passed
if (!isset($la7nData))
    // Cannot proceed --> redirect to maktabet el al7an
    echo '<script> location.replace("http://madraset-elshamamsa.com/al7an"); </script>';
?>

<!-- Parse audio field -->
<!-- Format:
{
  "AudioMemebers": [
    {
      "PlayerURL": "https://dl.dropbox.com/s/1a4wx5dru90kb6b/MaradMazmorKeyahk.mp3",
      "ServerFile": "MaradMazmorKeyahk",
      "Description": "",
      "DownloadURL": "https://www.dropbox.com/s/1a4wx5dru90kb6b/MaradMazmorKeyahk.mp3?dl=1",
      "RenameString": "لحن_مرد_مزمور_كيهك.mp3"
    }
  ],
  "VideoMembers":  [
    {
      "VideoURL": "https://www.youtube.com/embed/Y0IvWMeT6ik?rel=0&amp;showinfo=0",
      "Description": ""
    }
  ]
}
-->
<section class="container bg-white mt-1 mb-2 px-0 d-print-none">
    <div class="accordion mb-3" id="audioSection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingAudioSection">
                <button data-mdb-collapse-init class="accordion-button bg-al7an" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseAudioSection" aria-expanded="true"
                    aria-controls="collapseAudioSection">
                    <i class="fas fa-headphones me-2"></i>
                    سماع اللحن
                </button>
            </h2>

            <div id="collapseAudioSection" class="accordion-collapse collapse show"
                aria-labelledby="headingAudioSection" data-mdb-parent="#audioSection">
                <div class="accordion-body">
                    <div class="form-check text-large">
                        <label class="form-check-label" for="la7n7efzSelect">
                            حفظت اللحن؟
                        </label>
                        <input class="form-check-input" type="checkbox" value="" id="la7n7efzSelect"
                            onclick="la7n7efzModal();" <?php if ($isUser7afezLa7n == 0)
                                echo 'disabled'; ?> />
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="learnModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">حفظت اللحن؟</h5>
                                    <button type="button" class="btn-close" data-mdb-ripple-init
                                        data-mdb-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    ده مش بس معناه إنك عارف تقول اللحن ... معناه إنك عارف
                                    <span class="fw-bold">تصلّيه</span>
                                    ... يعني فاهم معانبه و حاسسها و تقوله بالروح و الذهن
                                    <br>
                                    لو كده يبقى يبقى احتفل لأنك عملت حاجة كويسة 🎉 و صلّي باللحن ده على طول 🙏
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-mdb-ripple-init
                                        data-mdb-dismiss="modal"
                                        onclick="document.getElementById('la7n7efzSelect').checked = false;">لأ
                                        لسة</button>
                                    <button type="button" class="btn btn-primary" data-mdb-ripple-init
                                        data-mdb-dismiss="modal" onclick="la7n7efzChange();">آه، حفظته</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert d-none my-3 d-flex justify-content-between" role="alert" id="la7n-learn-toast">
                        <div id="la7n-learn-toast-message">
                        </div>
                    </div>
                    <?php
                    if ($userExists == 1 && $isUser7afezLa7n == 0)
                        echo '
                        <p class="text-secondary" id="must-listen-disclaimer">
                            لازم تسمع اللحن على الأقل مرة (من ال audio player) عشان تتأكد إنك حافظه
                        </p>
                        ';
                    else if ($userExists == 0)
                        echo '
                        <p class="text-secondary text-large">
                        عشان نعرف نسجّل حفظك للألحان، يا ريت تعمل
                        <a href = "https://madraset-elshamamsa.com/login.php">log in</a>
                        لو عندك account
                        ، أو
                        <a href = "https://madraset-elshamamsa.com/signup.php">sign up</a>
                        لو ماعندكش
                        </p>
                        ';
                    ?>

                    <?php
                    $audioObject = json_decode($la7nData["Audio"]);
                    $la7nTitle = $la7nData["La7nTitle"] ?? '';
                    $btnCounter = 0; // global index for la7nPlayerLoad()
                    
                    if (sizeof($audioObject->{'AudioMemebers'}) > 0) {
                        for ($loopCounter = 0; $loopCounter < sizeof($audioObject->{'AudioMemebers'}); $loopCounter++) {
                            $desc = $audioObject->{'AudioMemebers'}[$loopCounter]->{'Description'};
                            $serverFile = $audioObject->{'AudioMemebers'}[$loopCounter]->{'ServerFile'};
                            $renameStr = $audioObject->{'AudioMemebers'}[$loopCounter]->{'RenameString'};
                            $fileExt = strtolower(pathinfo($renameStr, PATHINFO_EXTENSION));
                            $mimeType = match ($fileExt) {
                                'm4a' => 'audio/mp4',
                                'ogg' => 'audio/ogg',
                                default => 'audio/mpeg',
                            };
                            $urlExt = ($fileExt === 'm4a') ? 'mp4' : $fileExt;
                            $audioSrc = 'https://assets.madraset-elshamamsa.com/audio/al7an/' . $serverFile . '?t=.' . $urlExt;
                            $downloadHref = '/php/download-audio.php?file=' . urlencode($serverFile) . '&rename=' . urlencode($renameStr);
                            $subtitle = ($desc ? $desc . ' — ' : '') . 'تسجيل ' . $la7nData["Tasgil"];

                            // Full-width recording row: label (right in RTL) | actions (left in RTL)
                            echo '
                            <div class="la7n-recording-row alert border border-secondary">
                                <!-- Hidden audio element (no controls) -->
                                <audio id="la7n-audio-' . $btnCounter . '"
                                       preload="metadata"
                                       playsinline
                                       class="la7n-audio"
                                       onplaying="la7nAudioPlayEvent()">
                                    <source src="' . $audioSrc . '" type="' . $mimeType . '">
                                </audio>

                                <!-- Recording label (right in RTL) -->
                                <div class="la7n-recording-label text-dark">
                                    <i class="fas fa-microphone"></i>
                                    <span>' . ($desc ?: 'تسجيل ' . htmlspecialchars($la7nData['Tasgil'], ENT_QUOTES)) . '</span>
                                </div>

                                <!-- Action buttons (left in RTL) -->
                                <div class="la7n-recording-actions">
                                    <button class="la7n-play-btn"
                                            data-audio-id="la7n-audio-' . $btnCounter . '"
                                            data-btn-index="' . $btnCounter . '"
                                            data-title="' . htmlspecialchars($la7nTitle, ENT_QUOTES) . '"
                                            data-subtitle="' . htmlspecialchars($subtitle, ENT_QUOTES) . '"
                                            onclick="la7nPlayerLoad(this)">
                                        <span class="la7n-play-btn-icon"><i class="fas fa-play"></i></span>
                                        <span>استماع</span>
                                    </button>
                                    <a class="btn btn-outline-secondary"
                                       href="' . $downloadHref . '"

                                       download="' . htmlspecialchars($renameStr, ENT_QUOTES) . '"
                                       title="تنزيل">
                                        <i class="fas fa-download me-1"></i> تنزيل
                                    </a>
                                </div>
                            </div>
                            ';
                            $btnCounter++;
                        }
                    }

                    $catFileName = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
                    $ext = pathinfo($catFileName, PATHINFO_EXTENSION);
                    $catName = strtolower(basename($catFileName, "." . $ext));
                    $soundCloudSlug = $audioObject->{'SoundCloudSlug'} ?? null;
                    if (is_string($soundCloudSlug) && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $soundCloudSlug))
                        $catName = $soundCloudSlug;
                    elseif (sizeof($audioObject->{'AudioMemebers'}) > 1)
                        $catName = $catName . "-1";
                    echo '
                    <!-- Start Promo Section -->
                    <div class="alert alert-warning container text-large text-center rounded" role="alert">
                        <i class="fab fa-soundcloud fa-lg me-2"></i>
                        تقدر تسمع اللحن على
                        <a href="https://soundcloud.com/shamamsa-mef/' . $catName . '" class="alert-link">
                            قناة المدرسة على SoundCloud
                        </a>
                    </div>
                    <!-- End Promo Section -->
                    ';

                    if ($audioObject->{'VideoMembers'} && sizeof($audioObject->{'VideoMembers'}) > 0) {
                        for ($loopCounter = 0; $loopCounter < sizeof($audioObject->{'VideoMembers'}); $loopCounter++) {
                            echo
                                '<p class="my-1"><i class="fas fa-video me-2 text-secondary small"></i>' . $audioObject->{'VideoMembers'}[$loopCounter]->{'Description'} . ' - 
                            تسجيل ' . $la7nData["Tasgil"] . '</p>
                            <div class="ratio ratio-16x9 d-print-none container mb-3">
                            <iframe
                                src="' . $audioObject->{'VideoMembers'}[$loopCounter]->{'VideoURL'} . '"
                                allowfullscreen
                            ></iframe>
                            <div id="videoMask" class="mask waves-effect waves-light rgba-white-slight" onclick="la7nAudioPlayEvent();"></div>
                            </div>
                        ';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     Global Sticky Audio Player (Spotify-style fixed bottom bar)
     ════════════════════════════════════════════════════════════ -->
<div id="la7n-global-player" role="region" aria-label="مشغل الألحان">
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
                <input type="range" class="la7n-progress-range" id="la7n-progress" min="0" max="100" value="0"
                    step="0.1" aria-label="شريط التقدم">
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
