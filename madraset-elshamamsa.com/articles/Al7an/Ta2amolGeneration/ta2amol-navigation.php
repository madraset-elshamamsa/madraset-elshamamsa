<?php
if (!isset($ta2amolId))
    echo '<script> location.replace("https://madraset-elshamamsa.com/articles/html/Al7an.php"); </script>';
?>

<section id="ta2amol-navigation-container" class="container card my-2 py-3 mb-5 bg-light d-none" data-unread-block data-category="<?php echo $cat; ?>">
    <div class="p-2">
        <div class="d-print-none">
            <h3 class=""><i class="fas fa-gift me-2"></i>تأملات تانية<span data-unread-heading> من <?php echo $cat; ?></span></h3>
            <div id="ta2amol-related-cards">
                <!-- Will be populated by JS -->
            </div>
            <a id="ta2amol-related-more" class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface d-none" href="https://madraset-elshamamsa.com/articles/html/Al7an.php?q=<?php echo urlencode($cat); ?>">تأملات تانية</a>
        </div>
    </div>
</section>
<script src="/js/unread-suggestions.js?v=1" defer></script>