(function () {
    var form = document.getElementById('tour-book');
    if (!form) return;

    var adultPrice = parseFloat(form.getAttribute('data-adult-price') || '0') || 0;

    function money(amount) {
        return '$' + Math.round(amount).toLocaleString('en-US');
    }

    function valueOf(id) {
        var input = document.getElementById(id);
        if (!input) return 0;
        return Math.max(0, parseInt(input.value || '0', 10) || 0);
    }

    function setValue(id, next) {
        var input = document.getElementById(id);
        if (!input) return;
        var min = parseInt(input.min || '0', 10);
        var max = parseInt(input.max || '20', 10);
        input.value = String(Math.min(max, Math.max(min, next)));
    }

    function render() {
        var adults = Math.max(1, valueOf('adults'));
        setValue('adults', adults);

        var lines = document.getElementById('quote-lines');
        var totalEl = document.getElementById('quote-total');
        if (!lines || !totalEl) return;

        lines.replaceChildren();
        var total = adultPrice * adults;

        var adultItem = document.createElement('li');
        adultItem.innerHTML = '<span>' + adults + ' × Adult</span><strong>' + money(adultPrice * adults) + '</strong>';
        lines.appendChild(adultItem);

        form.querySelectorAll('[data-bracket]').forEach(function (row) {
            var key = row.getAttribute('data-key');
            var price = parseFloat(row.getAttribute('data-price') || '0') || 0;
            var label = row.getAttribute('data-label') || 'Child';
            var qty = valueOf(key);
            if (qty < 1) return;
            total += price * qty;
            var item = document.createElement('li');
            item.innerHTML = '<span>' + qty + ' × ' + label + '</span><strong>' + money(price * qty) + '</strong>';
            lines.appendChild(item);
        });

        totalEl.textContent = money(total);
    }

    form.querySelectorAll('.qty-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-target');
            var step = parseInt(btn.getAttribute('data-qty') || '0', 10);
            setValue(target, valueOf(target) + step);
            render();
        });
    });

    form.querySelectorAll('input[type="number"]').forEach(function (input) {
        input.addEventListener('input', render);
        input.addEventListener('change', render);
    });

    var today = new Date().toISOString().slice(0, 10);
    form.querySelectorAll('input[type="date"]').forEach(function (input) {
        if (!input.min) input.min = today;
    });

    render();
})();
