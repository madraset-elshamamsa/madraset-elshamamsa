<?php
/**
 * school-card.php
 * Reusable card for one school in the catalog grid.
 * Expects: $school (array with keys: id, name, description, url, image_url, library_url)
 */
$schoolSlug = htmlspecialchars($school['url']);
$schoolId = (int) $school['id'];
?>
<article class="card h-100 el-school-card" data-school-id="<?php echo $schoolId; ?>"
    data-search-text="<?php echo htmlspecialchars(strtolower(trim(($school['name'] ?? '') . ' ' . ($school['description'] ?? '')))); ?>">

    <?php if ($school['image_url']): ?>
        <img src="<?php echo htmlspecialchars($school['image_url']); ?>"
            alt="<?php echo htmlspecialchars($school['name']); ?>" class="card-img-top el-school-card__img"
            loading="lazy" />
    <?php endif; ?>

    <div class="card-body d-flex flex-column">
        <h3 class="card-title el-school-card__name">
            <?php echo htmlspecialchars($school['name']); ?>
        </h3>
        <?php if ($school['description']): ?>
            <p class="card-text text-muted">
                <?php echo htmlspecialchars($school['description']); ?>
            </p>
        <?php endif; ?>

        <!-- Progress bar: skeleton shown by default, replaced by JS on login -->
        <div id="el-school-progress-<?php echo $schoolId; ?>" class="el-progress-wrap mt-auto">
            <div class="el-skeleton__bar" aria-hidden="true"></div>
        </div>
    </div>

    <div class="card-footer d-flex gap-2">
        <a href="https://madraset-elshamamsa.com/elearning/<?php echo $schoolSlug; ?>/"
            class="btn btn-primary btn-sm flex-fill">
            التفاصيل
            <i class="fas fa-arrow-left mx-1"></i>
        </a>
        <?php if ($school['library_url']): ?>
            <a href="<?php echo htmlspecialchars($school['library_url']); ?>" class="btn btn-outline-secondary btn-sm"
                title="المكتبة" target="_blank" rel="noopener">
                <i class="fas fa-book-open"></i>
            </a>
        <?php endif; ?>
    </div>

</article>