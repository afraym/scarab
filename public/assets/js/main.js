(function () {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#site-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    function labelFor(adults, children) {
        return adults + (adults === 1 ? ' Adult' : ' Adults') + ', ' + children + (children === 1 ? ' Child' : ' Children');
    }

    document.querySelectorAll('[data-travelers]').forEach(function (box) {
        var adultsInput = box.querySelector('input[name="adults"]');
        var childrenInput = box.querySelector('input[name="children"]');
        var label = box.querySelector('[data-travelers-label]');
        var button = box.querySelector('.travelers-btn');

        function sync() {
            var adults = Math.max(1, parseInt(adultsInput.value || '1', 10));
            var children = Math.max(0, parseInt(childrenInput.value || '0', 10));
            adultsInput.value = String(adults);
            childrenInput.value = String(children);
            box.querySelector('[data-count="adults"]').textContent = String(adults);
            box.querySelector('[data-count="children"]').textContent = String(children);
            label.textContent = labelFor(adults, children);
        }

        button.addEventListener('click', function () {
            var open = box.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        box.querySelectorAll('[data-step]').forEach(function (step) {
            step.addEventListener('click', function () {
                var target = step.getAttribute('data-target');
                var input = target === 'adults' ? adultsInput : childrenInput;
                var next = parseInt(input.value || '0', 10) + parseInt(step.getAttribute('data-step'), 10);
                if (target === 'adults') next = Math.min(12, Math.max(1, next));
                if (target === 'children') next = Math.min(10, Math.max(0, next));
                input.value = String(next);
                sync();
            });
        });
    });

    document.addEventListener('click', function (event) {
        document.querySelectorAll('[data-travelers].is-open').forEach(function (box) {
            if (!box.contains(event.target)) {
                box.classList.remove('is-open');
                var button = box.querySelector('.travelers-btn');
                if (button) button.setAttribute('aria-expanded', 'false');
            }
        });
    });

    var today = new Date().toISOString().slice(0, 10);
    document.querySelectorAll('input[type="date"]').forEach(function (input) {
        if (!input.min) input.min = today;
    });

    document.querySelectorAll('[data-search-shell]').forEach(function (shell) {
        var toggle = shell.querySelector('[data-search-toggle]');
        var panel = shell.querySelector('.search-card');
        if (!toggle || !panel) return;

        function setOpen(open) {
            shell.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                var first = panel.querySelector('input, select, button.btn-search');
                if (first) {
                    window.setTimeout(function () {
                        try { first.focus({ preventScroll: true }); } catch (e) { first.focus(); }
                    }, 280);
                }
            }
        }

        toggle.addEventListener('click', function () {
            setOpen(!shell.classList.contains('is-open'));
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && shell.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    });

    document.querySelectorAll('[data-filter-group]').forEach(function (bar) {
        var scope = document.querySelector(bar.getAttribute('data-filter-group'));
        if (!scope) return;
        var buttons = bar.querySelectorAll('[data-filter]');
        function apply(key) {
            buttons.forEach(function (button) {
                button.classList.toggle('is-active', button.getAttribute('data-filter') === key);
            });
            scope.querySelectorAll('[data-item]').forEach(function (card) {
                card.hidden = key !== 'all' && card.getAttribute('data-item') !== key;
            });
        }
        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                apply(button.getAttribute('data-filter'));
            });
        });
        var initial = new URLSearchParams(window.location.search).get(bar.getAttribute('data-query') || 'region');
        if (initial) apply(initial);
    });
})();
