<?php
if (!isset($wa3zaId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Wa3zat.php"); </script>';
?>
<!-- Format:
{
  "PicturesData":
  [
    {
      "Picture": "",
      "Description": "BoulesRe7la3/بطاقة_الرحلة.txt"
    },
    {
      "Picture": "",
      "Description": "BoulesRe7la3/تفاصيل_الرحلة.txt"
    },
    {
      "Picture": "",
      "Description": "BoulesRe7la3/دروس_من_الرحلة.txt"
    }
  ]
}
-->

<?php

$cardObject = !empty($articleData["ArticleBody"]) ? json_decode($articleData["ArticleBody"]) : null;
$picturesData = is_object($cardObject) ? ($cardObject->{'PicturesData'} ?? []) : [];

$cdnContentPrefix = "https://assets.madraset-elshamamsa.com/content/articles/wa3zat/";

if (!empty($pwaRenderingPublicCopy)) {
    $readPublicSermonBody = static function (string $url) use ($cdnContentPrefix): string {
        if (!str_starts_with($url, $cdnContentPrefix) || strpbrk($url, "?#\\\r\n") !== false) {
            throw new RuntimeException('Unexpected sermon body URL');
        }
        $parts = explode('/', substr($url, strlen($cdnContentPrefix)));
        foreach ($parts as &$part) {
            $part = rawurldecode($part);
            if ($part === '' || $part === '.' || $part === '..' ||
                preg_match('~[/\\\\\x00-\x1f\x7f]~', $part)) {
                throw new RuntimeException('Unexpected sermon body path');
            }
            $part = rawurlencode($part);
        }
        unset($part);
        $context = stream_context_create(['http' => ['timeout' => 8, 'follow_location' => 0]]);
        $stream = @fopen($cdnContentPrefix . implode('/', $parts), 'rb', false, $context);
        if ($stream === false) {
            throw new RuntimeException('Sermon body is unavailable');
        }
        try {
            $limit = 1024 * 1024;
            $description = stream_get_contents($stream, $limit + 1);
            $metadata = stream_get_meta_data($stream);
            $headers = $metadata['wrapper_data'] ?? [];
            $lengthHeaders = preg_grep('~^Content-Length:\s*\d+\s*$~i', $headers);
            $expectedLength = $lengthHeaders ? (int) substr(reset($lengthHeaders), strlen('Content-Length:')) : null;
            if (!preg_match('~^HTTP/\S+ 200(?:\s|$)~', $headers[0] ?? '') ||
                !preg_grep('~^Content-Type:\s*text/(?:html|plain)(?:\s*;|\s*$)~i', $headers) ||
                $metadata['timed_out'] || !feof($stream) || $description === false || strlen($description) > $limit ||
                ($expectedLength !== null && strlen($description) !== $expectedLength) ||
                trim(strip_tags($description)) === '') {
                throw new RuntimeException('Sermon body is incomplete');
            }
            return $description;
        } finally {
            fclose($stream);
        }
    };
}

$outlineArticle = [];
$hasArticleOutline = !empty($articleData["ArticleOutline"]);
if ($hasArticleOutline) {
    $cardObject = json_decode($articleData["ArticleOutline"]);
    $outlineArticle = is_object($cardObject) ? ($cardObject->{'Outline'} ?? []) : [];
}

?>

<div class="container card p-0">

    <div class="accordion mb-3" id="bodySection">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArticleBody">
                <button data-mdb-collapse-init class="accordion-button bg-danger" type="button"
                    data-mdb-toggle="collapse" data-mdb-target="#collapseArticleBody" aria-expanded="true"
                    aria-controls="collapseArticleBody">
                    <i class="fas fa-pen me-2"></i>
                    ملخص الوعظة
                </button>
            </h2>
            <div id="collapseArticleBody" class="accordion-collapse collapse show" aria-labelledby="headingArticleBody"
                data-mdb-parent="#bodySection">
                <div class="accordion-body text-large">

                    <?php
                    if (!empty($articleData["cdnFile"]) && isset($readPublicSermonBody)) {
                        echo '<div id="wa3zaBodyContent">' . $readPublicSermonBody($articleData["cdnFile"]) . '</div>';
                    } elseif ($articleData["cdnFile"] != null) {
                        echo '
                        <div id="wa3zaBodyContent" data-cdn-url="' . $articleData["cdnFile"] . '">
                            <div class="d-flex justify-content-center my-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>';
                    } else {
                        for ($i = 0; $i < sizeof($picturesData); $i++) {
                            $currentOutline = $outlineArticle[$i] ?? null;
                            echo '
                            <section id="section' . $i . '">';
                            if ($hasArticleOutline && $currentOutline)
                                echo '
                                <h2 class="indigo-text mb-5">' . ($currentOutline->{'Title'} ?? '') . '</h2>';
                            echo '
                            <div class="clearfix mb-5">';
                            if ($picturesData[$i]->{"Picture"} != "")
                                echo '
                                <div class="float-lg-end col-12 text-center" id="col-img-' . $i . '">
                                    <a href="' . $picturesData[$i]->{"Picture"} . '">
                                        <img data-lazysrc="' . $picturesData[$i]->{"Picture"} . '" class="img-fluid mx-2 mb-3" alt="" id="img-' . $i . '">
                                    </a>
                                </div>';
                            if ($picturesData[$i]->{"Description"} != "") {
                                echo '
                                <div class="text-large text-readable">';
                                $descriptionUrl = $cdnContentPrefix . $picturesData[$i]->{"Description"};
                                $description = isset($readPublicSermonBody)
                                    ? $readPublicSermonBody($descriptionUrl)
                                    : file_get_contents($descriptionUrl);
                                echo $description;
                                echo '
                                </div>';
                            }
                            echo '
                            </div>

                            </section>';
                            if ($i < sizeof($picturesData) - 1)
                                echo '
                                <hr class = "py-3 my-5 px-0 mx-0 bg-wa3za-complementary">
                                ';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
