<?php $pwaInstallIllustrated = !empty($pwaInstallIllustrated); ?>
<ol class="mb-0">
    <li class="mb-2">
        افتح <a href="https://madraset-elshamamsa.com/">الصفحة الرئيسية</a> في <bdi>Safari</bdi>.
    </li>
    <li class="mb-2">
        دوس على <strong>مشاركة</strong> <bdi>(Share)</bdi>.
        <?php if ($pwaInstallIllustrated): ?>
            <br><img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/SafariShare.jpg">
        <?php endif; ?>
    </li>
    <li class="mb-2">
        اختار <strong>إضافة إلى الشاشة الرئيسية</strong> <bdi class="text-nowrap">(Add to Home Screen)</bdi>.
        <?php if ($pwaInstallIllustrated): ?>
            <br><img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-AddToHome.jpg">
        <?php endif; ?>
    </li>
    <li class="mb-2">
        لو ظهر اختيار <strong>فتح كتطبيق ويب</strong> <bdi class="text-nowrap">(Open as Web App)</bdi>، فعّله، وبعدين دوس <strong>إضافة</strong> <bdi>(Add)</bdi>.
        <?php if ($pwaInstallIllustrated): ?>
            <br><img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Safari-Add.jpg">
        <?php endif; ?>
    </li>
    <li>
        افتح التطبيق من أيقونته على الشاشة الرئيسية.
        <?php if ($pwaInstallIllustrated): ?>
            <br><img class="img-fluid mx-md-2 m-3" alt="" src="https://assets.madraset-elshamamsa.com/images/notifications/Shortcut.JPG">
        <?php endif; ?>
    </li>
</ol>
