document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initPasswordToggles();
    initRegisterCheck();
    initAlerts();
});

function initSidebar() {
    var sidebar = document.getElementById('sidebar');
    var menuToggle = document.getElementById('menuToggle');
    var overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !menuToggle || !overlay) {
        return;
    }

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    menuToggle.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 860) {
            closeSidebar();
        }
    });
}

function initPasswordToggles() {
    var buttons = document.querySelectorAll('.toggle-password');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-target'));
            if (!input) {
                return;
            }
            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Hide';
            } else {
                input.type = 'password';
                button.textContent = 'Show';
            }
        });
    });
}

function initRegisterCheck() {
    var form = document.getElementById('registerForm');
    var errorBox = document.getElementById('clientError');

    if (!form || !errorBox) {
        return;
    }

    form.addEventListener('submit', function (event) {
        var password = document.getElementById('password').value;
        var confirm = document.getElementById('confirm_password').value;

        if (password !== confirm) {
            event.preventDefault();
            errorBox.textContent = 'Passwords do not match. Please try again.';
            errorBox.classList.remove('is-hidden');
            document.getElementById('confirm_password').focus();
        } else {
            errorBox.classList.add('is-hidden');
        }
    });
}

function initAlerts() {
    var alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alertBox) {
        var closeButton = alertBox.querySelector('.alert-close');

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                alertBox.remove();
            });
        }

        if (alertBox.classList.contains('alert-success')) {
            setTimeout(function () {
                alertBox.style.opacity = '0';
                setTimeout(function () {
                    alertBox.remove();
                }, 400);
            }, 5000);
        }
    });
}