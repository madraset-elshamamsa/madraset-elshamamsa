<?php // Home page version of php/benefit-support.php (same wording, card layout). ?>
<section class="container h2-reveal">
    <div class="h2-duo">
        <div class="h2-card" style="--c:#27ae60">
            <h3><i class="fas fa-gift" aria-hidden="true"></i>استفد من الموقع</h3>
            <ul>
                <li><span class="h2-ic"><i class="fas fa-sun" aria-hidden="true"></i></span><span>ادخل على <a href="https://madraset-elshamamsa.com/page-of-the-day.php">صفحة اليوم</a> هتلاقي موضوع مناسب لكل يوم 💡 ... مع آية و سنكسار اليوم 📅</span></li>
                <li><span class="h2-ic"><i class="fas fa-bell" aria-hidden="true"></i></span><span>اعمل bookmark 🔖 للموقع على جهازك و اشترك في ال notifications 🔔 من <a href="https://madraset-elshamamsa.com/my-notifications.php">هنا</a></span></li>
                <li><span class="h2-ic"><i class="fas fa-search" aria-hidden="true"></i></span><span>لو بتدوّر على حاجة أو موضوع معيّن ادخل على صفحة <a href="https://madraset-elshamamsa.com/search.php">البحث</a> 🔎</span></li>
                <?php if ($userLoggedIn === 1): ?>
                <li><span class="h2-ic"><i class="fas fa-trophy" aria-hidden="true"></i></span><span>ادخل على صفحة <a href="https://madraset-elshamamsa.com/myAccount.php">حسابي</a> و شوف الصفحات اللي عجبتك ⭐ و دولاب بطولاتك 🏆</span></li>
                <?php else: ?>
                <li><span class="h2-ic"><i class="fas fa-trophy" aria-hidden="true"></i></span><span>ادخل على حسابك على الموقع من <a href="https://madraset-elshamamsa.com/myAccount.php">هنا</a> و شوف الصفحات اللي عجبتك ⭐ و دولاب بطولاتك 🏆</span></li>
                <?php endif; ?>
            </ul>
            <img class="h2-card-kid" src="<?php echo $homeArt; ?>cast-bishoy.webp?v=1" alt="" loading="lazy">
        </div>
        <div class="h2-card" style="--c:#e8505b">
            <h3><i class="fas fa-hands-helping" aria-hidden="true"></i>ساعد الموقع</h3>
            <ul>
                <li><span class="h2-ic"><i class="fas fa-praying-hands" aria-hidden="true"></i></span><span>الصلاة من أجل هذه الخدمة عشان ربنا يبارك فيها 🙏</span></li>
                <li><span class="h2-ic"><i class="fas fa-share-alt" aria-hidden="true"></i></span><span>اعمل share للصفحات اللي عجبتك و استخدمها في خدمتك 🔗</span></li>
                <li><span class="h2-ic"><i class="fas fa-comment-dots" aria-hidden="true"></i></span><span>كلمنا و قل لنا رأيك و اقتراحاتك من خلال ال form اللي في كل صفحة ✏️</span></li>
            </ul>
        </div>
    </div>
</section>
