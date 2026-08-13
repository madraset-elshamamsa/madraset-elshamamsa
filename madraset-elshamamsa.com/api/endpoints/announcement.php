<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

$db = connect();

switch ($_SERVER["REQUEST_METHOD"]) {
    case 'GET':
        getAnnouncement($db);
        break;
    default:
        echo json_encode(["message" => "Method Not Allowed"]);
        break;
}

// Fetch announcement details
// Use case: by default in all pages
function getAnnouncement($db)
{
    try {
        $todayDate = date('Y-m-d');
        $sql = "SELECT * FROM SocialMediaPosts WHERE '" . $todayDate . "' >= FromDate AND '" . $todayDate . "' <= ToDate";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rowSocial = $stmt->fetch();

        $socialDbName = "";
        $socialBgName = "";
        $socialBadgeText = "";
        $socialMessage = "";

        if ($rowSocial) {
            $articleIdForSocial = $rowSocial['ArticleID'];

            if ($rowSocial['Library'] == "Ma3lomat3amma" && $articleIdForSocial != 0) {
                $socialDbName = "Ma3lomat3amma";
                $socialIdColumnName = "Ma3lomaID";
            } else if ($rowSocial['Library'] == "KotobWTa2amolat" && $articleIdForSocial != 0) {
                $socialDbName = "KotobWTa2amolat";
                $socialIdColumnName = "KetabID";
            } else if ($rowSocial['Library'] == "Seneksar" && $articleIdForSocial != 0) {
                $socialDbName = "Seneksar";
                $socialIdColumnName = "ID";
            } else if ($rowSocial['Library'] == "Wa3za" && $articleIdForSocial != 0) {
                $socialDbName = "Wa3zat";
                $socialIdColumnName = "Wa3zaID";
            } else if ($rowSocial['Library'] == "La7n" && $articleIdForSocial != 0) {
                $socialDbName = "Al7an";
                $socialIdColumnName = "La7nID";
            } else if ($rowSocial['Library'] == "Cartoon" && $articleIdForSocial != 0) {
                $socialDbName = "BibleCartoon";
                $socialIdColumnName = "CartoonID";
            } else if ($rowSocial['Library'] == "Ta2amol" && $articleIdForSocial != 0) {
                $socialDbName = "Ta2amolatAl7an";
                $socialIdColumnName = "Ta2amolID";
            } else if ($rowSocial['Library'] == "A3iad" && $articleIdForSocial != 0) {
                $socialDbName = "A3iad";
                $socialIdColumnName = "ArticleID";
            } else if ($rowSocial['Library'] == "Verse" && $articleIdForSocial != 0) {
                $socialDbName = "VerseWithExplanation";
                $socialIdColumnName = "ID";
            } else if ($rowSocial['Library'] == "BibleSummary" && $articleIdForSocial != 0) {
                $socialDbName = "BibleSummary";
                $socialIdColumnName = "ID";
            } else if ($rowSocial['Library'] == "Tari5" && $articleIdForSocial != 0) {
                $socialDbName = "Tari5Kenisa";
                $socialIdColumnName = "ID";
            } else if ($rowSocial['Library'] == "Taqs" && $articleIdForSocial != 0) {
                $socialDbName = "TaqsArticles";
                $socialIdColumnName = "ID";
            } else if ($rowSocial['Library'] == "AqwalAba2" && $articleIdForSocial != 0) {
                $socialDbName = "AqwalAba2";
                $socialIdColumnName = "QuoteID";
            } else if ($rowSocial['Library'] == "Coptic" && $articleIdForSocial != 0) {
                $socialDbName = "CopticLessons";
                $socialIdColumnName = "DarsID";
            }

            if ($socialDbName != "") {
                $sql = "SELECT * FROM " . $socialDbName . " WHERE " . $socialIdColumnName . " = " . $articleIdForSocial;
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $rowSocialDetail = $stmt->fetch();
            }

            if ($rowSocial['Library'] == "Ma3lomat3amma") {
                $socialBgName = "ma3loma";
                $socialBadgeText = "معلومة";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Ma3lomaTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "KotobWTa2amolat") {
                $socialBgName = "ketab";
                $socialBadgeText = "كتاب";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['KetabTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Seneksar") {
                $socialBgName = "tari5";
                $socialBadgeText = "سنكسار";

                if ($articleIdForSocial != 0) {
                    $dateSeneksar = explode("-", $rowSocial['MainDay']);
                    $socialSeneksarObject = json_decode($rowSocialDetail["Qedisin"]);
                    $socialSaintsArray = $socialSeneksarObject->{'Saints'};
                    $currentSaint = $socialSaintsArray[0];

                    $socialMessage = '<a href = "https://madraset-elshamamsa.com/Seneksar.php?m=' . $dateSeneksar[1] . '&d=' . $dateSeneksar[2] .
                        '">' . $currentSaint->{'Title'} . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Wa3za") {
                $socialBgName = "wa3za";
                $socialBadgeText = "وعظة";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Wa3zaTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "La7n") {
                $socialBgName = "la7n";
                $socialBadgeText = "لحن";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['La7nTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Cartoon") {
                $socialBgName = "cartoon";
                $socialBadgeText = "كارتون";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['CartoonTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Ta2amol") {
                $socialBgName = "ta2amol";
                $socialBadgeText = "تأمل";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Ta2amolTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "A3iad") {
                $socialBgName = "taqs";
                $socialBadgeText = "عيد";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Verse") {
                $socialBgName = "primary";
                $socialBadgeText = "آية";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "https://madraset-elshamamsa.com/generateVerse.php?id=' . $rowSocialDetail['ID'] . '">' . $rowSocialDetail['Shahed'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "BibleSummary") {
                $socialBgName = "primary";
                $socialBadgeText = "ملخص";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Tari5") {
                $socialBgName = "tari5";
                $socialBadgeText = "معلومة";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Taqs") {
                $socialBgName = "taqs";
                $socialBadgeText = "طقس";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Title'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "AqwalAba2") {
                $socialBgName = "tari5";
                $socialBadgeText = "قول";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['Author'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            } else if ($rowSocial['Library'] == "Coptic") {
                $socialBgName = "coptic";
                $socialBadgeText = "درس";
                if ($articleIdForSocial != 0) {
                    $socialMessage = '<a href = "' . $rowSocialDetail['URL'] . '">' . $rowSocialDetail['DarsTitle'] . '</a>
                        - ' . $rowSocial['Comment'];
                } else {
                    $socialMessage = $rowSocial['Comment'];
                }
            }
        } else {
            /* Default one at the moment */
            $socialDbName = "Taqs";
            $socialBgName = "taqs";
            $socialBadgeText = "صوم";
            $socialMessage = '<a href="https://madraset-elshamamsa.com/articles/Taqs/SomEl3adra.php">صوم العدرا</a>';
            // Zico's announcement
            /*$socialDbName = "Ma3lomat3amma";
            $socialBgName = "ma3loma";
            $socialBadgeText = "جديد";
            $socialMessage = 'جربت تسأل <a href="https://madraset-elshamamsa.com/ask-zico.php">ذيكو</a> ؟';*/
        }
        echo json_encode(
            [
                "socialDbName" => $socialDbName,
                "socialBgName" => $socialBgName,
                "socialBadgeText" => $socialBadgeText,
                "socialMessage" => $socialMessage
            ]
        );
    } catch (Exception $e) {
        die("DB error: " . $e->getMessage());
    }
}