<?php $rowUser = $rowUser ?? null; ?>
<?php if ($rowUser): ?>
    <article class="my-5">
        <div data-mdb-input-init class="form-outline">
            <input type="number" id="userId" name="userId" class="form-control form-control-lg" disabled
                value="<?php echo esc_attr($rowUser['UserID']); ?>" />
            <label class="form-label" for="userId"><i class="fas fa-user-tag me-1"></i> ID
            </label>
        </div>
    </article>
<?php endif; ?>
<article class="my-5">
    <p class="text-info">الاسم ثنائي على الأقل (عربي أو English)</p>
    <div data-mdb-input-init class="form-outline">
        <input type="text" id="name" name="name" class="form-control form-control-lg" required
            value="<?php if ($rowUser)
                echo esc_attr($rowUser['FirstName'] . ' ' . $rowUser['LastName']); ?>" />
        <label class="form-label" for="name"><i class="fas fa-user-tag me-1"></i>الاسم*
        </label>
        <div class="invalid-feedback">من فضلك دخّل اسمك</div>
    </div>
</article>
<article class="my-5">
    <p class="text-info">Email حقيقي أنت بتستخدمه</p>
    <div data-mdb-input-init class="form-outline">
        <input type="email" id="email" name="email" class="form-control form-control-lg" autocomplete="username"
            required value="<?php if ($rowUser)
                echo esc_attr($rowUser['Mail']); ?>" />
        <label for="email" class="form-label"><i class="fas fa-envelope me-1"></i>Email*</label>
        <div class="invalid-feedback">من فضلك دخّل ال email</div>
    </div>
</article>
<article class="my-5">
    <p class="text-info">Password من حرفين على الأقل، تكون عارفها بس مش مستخدمها في حساباتك المهمة
    </p>
    <div class="d-flex align-items-start gap-2">
        <div data-mdb-input-init class="form-outline flex-grow-1">
            <input type="password" id="password" name="password" class="form-control form-control-lg"
                autocomplete="new-password" required
                value="<?php if ($rowUser)
                    echo '********'; // Do not echo actual password ?>" />
            <label for="password" class="form-label"><i class="fas fa-lock me-1"></i>Password*</label>
            <div class="invalid-feedback">من فضلك دخّل ال password</div>
        </div>
        <?php if (!$rowUser): ?>
            <button type="button" class="btn btn-outline-secondary btn-lg px-3"
                data-password-toggle="password" aria-controls="password"
                aria-label="إظهار كلمة المرور" hidden>
                <i class="fas fa-eye" aria-hidden="true"></i>
            </button>
        <?php endif; ?>
    </div>
</article>
<article class="my-5">
    <i class="fas fa-map-marker-alt me-1"></i>المكان*
    <select class="select" id="place" name="place" class="form-select form-select-lg form-control-lg w-100" required>
        <option value="Egypt" <?php if (!$rowUser || $rowUser['Place'] == "Egypt")
            echo 'selected'; ?>>مصر</option>
        <option value="RestOfAfrica" <?php if ($rowUser && $rowUser['Place'] == "RestOfAfrica")
            echo 'selected'; ?>>باقي
            دول أفريقيا
        </option>
        <option value="Gulf" <?php if ($rowUser && $rowUser['Place'] == "Gulf")
            echo 'selected'; ?>>الخليج العربي</option>
        <option value="RestOfAsia" <?php if ($rowUser && $rowUser['Place'] == "RestOfAsia")
            echo 'selected'; ?>>باقي دول
            آسيا</option>
        <option value="Europe" <?php if ($rowUser && $rowUser['Place'] == "Europe")
            echo 'selected'; ?>>أوروبا</option>
        <option value="AmericaAustralia" <?php if ($rowUser && $rowUser['Place'] == "AmericaAustralia")
            echo 'selected'; ?>>أمريكا
            الشمالية / الجنوبية / أستراليا</option>
    </select>
    <div class="invalid-feedback">من فضلك دخّل مكانك</div>
</article>
<article class="my-5 ">
    <p class="text-info">لو حابب دخّل تاريخ ميلادك عشان نعيّد عليك 🎂</p>
    <label for="birthday" class="form-label"><i class="fas fa-calendar me-1"></i>تاريخ
        الميلاد</label>
    <input type="date" id="birthday" name="birthday" class="form-control-lg"
        value="<?php if ($rowUser)
            echo esc_attr($rowUser['BirthDate']); ?>">
    <div class="invalid-feedback">من فضلك اتأكد من تاريخ الميلاد</div>
    <div id="parentConsentWrap" class="form-check mt-3 d-none">
        <input class="form-check-input" type="checkbox" value="1" id="parentConsent" name="parent_consent" disabled />
        <label class="form-check-label" for="parentConsent">أنا ولي الأمر وبعمل الحساب ده لابني/بنتي</label>
        <div class="invalid-feedback">ولي الأمر لازم يعلّم على المربع ده</div>
    </div>
</article>
<!-- Grid column -->
<div class="alert d-none mt-3 d-flex justify-content-between" role="alert" id="account-form-toast">
    <div id="account-form-toast-message">
    </div>
</div>
