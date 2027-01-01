<?php
if ($suggestions['near'] || $suggestions['other']) // There are other verses
{
    echo '<div class="d-print-none" data-unread-block>';
    echo '<h3 class=""><i class="fas fa-gift me-2"></i>آيات تانية' . ($suggestions['near'] ? '<span data-unread-heading> فيها ' . $cat . '</span>' : '') . '</h3>';

    unread_render($suggestions, 3, 'card-group mb-3');
    if (count($suggestions['near']) > 3) // There are similar mola5ast
    {
        echo '<a class="btn btn-secondary btn-rounded btn-lg btn-block lift-landkit ripple-surface" href="https://madraset-elshamamsa.com/verseOfTheDay.php?q=' . $cat . '">آيات تانية</a>';
    }
    echo '</div>';
}
