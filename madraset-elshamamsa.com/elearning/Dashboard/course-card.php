<?php
/**
 * course-card.php
 * Reusable card for one course in the School > Courses listing.
 * Expects: $course (array with keys: id, name, description, url, image_url, level)
 *          $schoolUrl (string) - the URL slug of the parent school
 */
$courseId = (int) $course['id'];
$courseUrl = htmlspecialchars($course['url'] ?? '');

$levelLabels = [1 => 'مبتدئ', 2 => 'متوسط', 3 => 'متقدّم'];
$levelColors = [1 => 'success', 2 => 'warning', 3 => 'danger'];
$level = (int) ($course['level'] ?? 0);
?>
<article class="card h-100 el-course-card" data-course-id="<?php echo $courseId; ?>"
    data-search-text="<?php echo htmlspecialchars(strtolower(trim(($course['name'] ?? '') . ' ' . ($course['description'] ?? '')))); ?>">

    <?php if ($course['image_url']): ?>
        <img src="<?php echo htmlspecialchars($course['image_url']); ?>"
            alt="<?php echo htmlspecialchars($course['name']); ?>" class="card-img-top el-course-card__img"
            loading="lazy" />
    <?php endif; ?>

    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h3 class="card-title el-course-card__name mb-0">
                <?php echo htmlspecialchars($course['name']); ?>
            </h3>
            <?php if ($level && isset($levelLabels[$level])): ?>
                <span class="badge bg-<?php echo $levelColors[$level]; ?> ms-2 flex-shrink-0">
                    <?php echo $levelLabels[$level]; ?>
                </span>
            <?php endif; ?>
        </div>

        <?php if ($course['description']): ?>
            <p class="card-text text-muted small">
                <?php echo htmlspecialchars($course['description']); ?>
            </p>
        <?php endif; ?>

        <!-- Progress bar: skeleton shown by default, hydrated by JS on login -->
        <div id="el-course-progress-<?php echo $courseId; ?>" class="el-progress-wrap mt-auto mb-1">
            <div class="el-skeleton__bar" aria-hidden="true"></div>
        </div>
        <small class="text-muted el-course-progress-label"
            id="el-course-progress-label-<?php echo $courseId; ?>"></small>
    </div>

    <div class="card-footer d-flex gap-2">
        <a href="https://madraset-elshamamsa.com/elearning/Lessons/?course_id=<?php echo $courseId; ?>"
            class="btn btn-primary btn-sm flex-fill">
            ابدأ
            <i class="fas fa-arrow-left mx-1"></i>
        </a>
    </div>

</article>