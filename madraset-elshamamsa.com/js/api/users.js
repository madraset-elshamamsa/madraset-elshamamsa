/** Caching Strategy: Cache First, then Network **/
// Highly static data
let userLoggedIn = false;

function escapeHTML(str) {
    if (!str) return "";
    return str.replace(/[&<>"']/g, function (m) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[m];
    });
}

async function getUser() {
    try {
        // Add timestamp to bypass cache and ensure fresh data
        const cacheBuster = 't=' + Date.now();
        const response = await fetch('/api/index.php/users?' + cacheBuster, {
            method: 'GET',
            cache: 'no-store', // Request-level no-cache
            credentials: 'include', // Ensure session cookies are sent even if on a subdomain
            headers: {
                'Content-Type': 'application/json',
            }
        });
        if (response.ok) {
            return await response.json();
        } else {
            console.warn('API Response not OK:', response.status);
            return null;
        }
    } catch (err) {
        console.error('Failed to fetch user:', err);
        return null;
    }
}

async function initializeUser() {
    let user = null;
    try {
        user = await getUser();
        // Removed localStorage.setItem to avoid stale data issues.
    } catch (err) {
        console.error('Initialization error:', err);
    }

    if (!user) {
        user = { isLoggedIn: false };
    }

    userLoggedIn = !!user.isLoggedIn;
    console.log('User status initialized:', userLoggedIn ? 'Logged In' : 'Guest');

    // Update rendering
    renderUser(user);
}

function renderUser(user) {
    if (!user) return;

    // Case 1: user is not logged in
    if (!user.isLoggedIn) {
        // console.log("Rendering guest view");

        const imagePathElem = document.getElementById("fetch-user-image");
        if (imagePathElem)
            imagePathElem.innerHTML = '<i class="fas fa-xl fa-user-circle"></i>';
        const navPathElem = document.getElementById("fetch-user-menu");
        if (navPathElem)
            navPathElem.innerHTML = '\
            <li><a class="dropdown-item text-end"href="https://madraset-elshamamsa.com/login.php">Log In</a></li> \
            <li><a class="dropdown-item text-end"href="https://madraset-elshamamsa.com/signup.php">Sign Up</a></li> \
        ';

        const contactFormDislaimerElem = document.getElementById("contact-form-disclaimer");
        if (contactFormDislaimerElem)
            contactFormDislaimerElem.innerHTML = '\
            <p class="small text-muted mb-3">\
                <i class="fas fa-user-circle me-1"></i>\
                عندك account؟\
                <a href="https://madraset-elshamamsa.com/login.php" class="fw-bold">Log in</a>\
                أو\
                <a href="https://madraset-elshamamsa.com/signup.php" class="fw-bold">Sign up</a>\
            </p>\
        ';
    }
    // Case 2: user is logged in
    else {
        // console.log("Rendering logged-in view");
        if (user.FirstName) {
            let fullName = user.FirstName;
            if (user.LastName) {
                fullName += " " + user.LastName;
            }

            const fullNameElem = document.getElementById("form-contact-name");
            if (fullNameElem) {
                fullNameElem.value = fullName;
                fullNameElem.placeholder = '';
                fullNameElem.disabled = true;
                // Float the MDB label above the prefilled value.
                fullNameElem.classList.add('active');
            }
        }
        if (user.Mail) {
            const mailElem = document.getElementById("form-contact-email");
            if (mailElem) {
                mailElem.value = user.Mail;
                mailElem.placeholder = '';
                mailElem.disabled = true;
                // Float the MDB label above the prefilled value.
                mailElem.classList.add('active');
            }
        }

        renderContactIdentity();

        const imagePathElem = document.getElementById("fetch-user-image");
        if (imagePathElem) {
            const fInitial = user.FirstName ? user.FirstName.trim().charAt(0) : "";
            const lInitial = user.LastName ? user.LastName.trim().charAt(0) : "";
            const initials = fInitial + " " + lInitial;
            imagePathElem.innerHTML = `<div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                style="width: 32px; height: 32px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase;">
                ${escapeHTML(initials)}</div>`;
        }


        const navPathElem = document.getElementById("fetch-user-menu");
        const userName = user.FirstName ?
            "أهلاً يا <strong>" + escapeHTML(user.FirstName) + "</strong>"
            :
            '';
        if (navPathElem) {
            navPathElem.innerHTML = ' \
            <li><span class="dropdown-item">'+ userName + '</span></li>\
            <li><hr class="dropdown-divider" /></li> \
            <li><a class="dropdown-item text-end" href="https://madraset-elshamamsa.com/myAccount.php">My Account</a></li> \
            <li><button type="button" class="dropdown-item text-end" id="logout-button">Log Out</button></li> \
        ';

            // Manually attach click event
            const logoutBtn = document.getElementById('logout-button');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function () {
                    const modalElement = document.getElementById('LogOutModal');
                    if (!modalElement) return;

                    try {
                        if (typeof mdb !== 'undefined' && mdb && typeof mdb.Modal === 'function') {
                            const modal = new mdb.Modal(modalElement);
                            modal.show();
                        } else if (typeof bootstrap !== 'undefined' && bootstrap && typeof bootstrap.Modal === 'function') {
                            const modal = new bootstrap.Modal(modalElement);
                            modal.show();
                        } else if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                            jQuery(modalElement).modal('show');
                        } else {
                            modalElement.classList.add('show');
                            modalElement.style.display = 'block';
                        }
                    } catch (err) {
                        console.warn('Modal open failed:', err);
                        modalElement.classList.add('show');
                        modalElement.style.display = 'block';
                    }
                });
            }
        }
    }

    // Hydrate CSRF tokens
    if (user.csrfTokens) {
        for (const [formName, token] of Object.entries(user.csrfTokens)) {
            const inputs = document.querySelectorAll(`input[data-csrf-form="${formName}"], input[name="csrf_token"][data-csrf-form="${formName}"]`);
            inputs.forEach(input => {
                input.value = token;
            });
        }

        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken && user.csrfTokens.default) {
            metaToken.setAttribute('content', user.csrfTokens.default);
        }

        if (window.jQuery && user.csrfTokens.default) {
            window.jQuery.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': user.csrfTokens.default }
            });
        }
    }
}

// Signed-in visitors don't retype their name and email in the contact form:
// show them as one quiet line with a link to edit them.
function renderContactIdentity() {
    const note = document.getElementById("contact-form-disclaimer");
    if (!note) return;

    const infoLink = '<a href="https://madraset-elshamamsa.com/myAccount.php?q=myInformation" class="fw-bold">بياناتك</a>';
    const fields = document.getElementById("contact-form-identity");
    const name = document.getElementById("form-contact-name")?.value.trim() || "";
    const mail = document.getElementById("form-contact-email")?.value.trim() || "";

    // The form needs a two-part name and an email. Keep the fields visible if one is missing.
    if (!fields || !/\S\s+\S/.test(name) || !mail) {
        note.innerHTML = '<p class="small text-muted mb-3">الاسم و ال email من ' + infoLink + '</p>';
        return;
    }

    fields.classList.add("d-none");
    note.innerHTML = '<p class="small text-muted mb-3"><i class="fas fa-user-circle me-1"></i>'
        + escapeHTML(name) + ' · <bdi>' + escapeHTML(mail) + '</bdi> (من ' + infoLink + ')</p>';
}

// Handle Back-Forward Cache (BFCache)
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        console.log('Page restored from BFCache, re-initializing user status.');
        initializeUser();
    }
});

// Cleanup old cache keys if any
try {
    localStorage.removeItem('shamamsaMEF-user-v1');
} catch (e) { }

export { initializeUser, userLoggedIn }
