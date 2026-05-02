<!-- Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4>اختار اللغة</h4>
            </div>
            <div class="modal-body">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="la7n3arabySelect"
                        onclick="settingsSaveClicked();" />
                    <label class="form-check-label" for="la7n3arabySelect">
                        عربي
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="la7nEbtySelect"
                        onclick="settingsSaveClicked();" />
                    <label class="form-check-label" for="la7nEbtySelect">
                        قبطي
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="la7nMo3arrabSelect"
                        onclick="settingsSaveClicked();" />
                    <label class="form-check-label" for="la7nMo3arrabSelect">
                        قبطي معرّب
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-mdb-dismiss="modal">Back</button>
            </div>
        </div>
    </div>
</div>

<div class="bg-light d-flex align-items-center justify-content-between py-2 my-2 border-top border-bottom d-print-none">
    <div>
        <button class="btn btn-outline-primary lift-landkit btn-md" onclick="showSettingsClicked();"
            data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#settingsModal"><i
                class="fas fa-cog"></i><span class="ms-2 d-none d-md-inline">اللغة</span></button>
        <button id="focusModeBtn" class="btn btn-outline-secondary lift-landkit btn-md ms-2" onclick="toggleFocusMode();"
            data-mdb-ripple-init>
            <i class="fas fa-expand"></i><span class="ms-2 d-none d-md-inline">وضع التركيز</span>
        </button>
        <!--
        <select id="lang-select" class="select form-select form-select-lg" multiple size="3">
            <option selected class="d-md-none">اللغة</option>
            <option value="la7n3arabySelect">عربي</option>
            <option value="la7nEbtySelect">قبطي</option>
            <option value="la7nMo3arrabSelect">قبطي مُعَرَّب</option>
        </select>
    -->
    </div>

    <!-- Font size -->
    <div class="def-number-input number-input align-items-center">
        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown();settingsSaveClicked();"
            class="minus btn btn-outline-primary btn-md btn-rounded"><i class="fas fa-minus"></i></button>
        <input id="la7nFontSize" class="quantity text-center" min="12" max="25" name="quantity" value="18" type="number"
            disabled>
        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp();settingsSaveClicked();"
            class="plus btn btn-outline-primary btn-md btn-rounded"><i class="fas fa-plus"></i></button>
    </div>
</div>