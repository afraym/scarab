(function () {
    var form = document.getElementById('builder');
    if (!form || !window.SCARAB) return;

    var rates = window.SCARAB.rates;
    var boatNames = window.SCARAB.boats;
    var activityNames = window.SCARAB.activities;
    var styleNames = window.SCARAB.styles;
    var daysInput = form.querySelector('#days');
    var daysLabel = document.getElementById('days-label');
    var boatBlock = document.getElementById('boat-block');

    function money(amount) {
        return '$' + Math.round(amount).toLocaleString('en-US');
    }

    function selected(name) {
        var el = form.querySelector('[name="' + name + '"]:checked');
        return el ? el.value : '';
    }

    function estimate() {
        var style = selected('style') || 'journey';
        var boat = selected('boat') || 'luxury';
        var days = Math.max(1, parseInt((daysInput && daysInput.value) || '1', 10));
        var adults = Math.max(1, parseInt(form.querySelector('[name="adults"]').value || '1', 10));
        var children = Math.max(0, parseInt(form.querySelector('[name="children"]').value || '0', 10));
        var lines = [];
        var perPerson = 0;

        if (style === 'cruise') {
            var nightly = rates.boats[boat] || rates.boats.luxury;
            var nights = Math.max(1, days - 1);
            perPerson += nightly * nights;
            lines.push([(boatNames[boat] || 'Cruise') + ' · ' + nights + (nights === 1 ? ' night' : ' nights'), nightly * nights]);
        } else {
            var daily = rates.day[style] || rates.day.journey;
            perPerson += daily * days;
            lines.push([(styleNames[style] || 'Journey') + ' · ' + days + (days === 1 ? ' day' : ' days'), daily * days]);
        }

        form.querySelectorAll('[name="activities[]"]:checked').forEach(function (box) {
            var price = rates.activities[box.value] || 0;
            perPerson += price;
            lines.push([activityNames[box.value] || box.value, price]);
        });

        var total = Math.round(perPerson * adults + perPerson * rates.child_rate * children);
        return { lines: lines, perPerson: Math.round(perPerson), total: total, adults: adults, children: children };
    }

    function render() {
        if (boatBlock) boatBlock.classList.toggle('is-hidden', selected('style') !== 'cruise');
        if (daysLabel && daysInput) daysLabel.textContent = daysInput.value;
        var quote = estimate();
        var list = document.getElementById('sum-lines');
        list.replaceChildren();
        quote.lines.forEach(function (line) {
            var item = document.createElement('li');
            var name = document.createElement('span');
            var price = document.createElement('strong');
            name.textContent = line[0];
            price.textContent = money(line[1]);
            item.append(name, price);
            list.append(item);
        });
        document.getElementById('sum-pp').textContent = money(quote.perPerson) + ' per adult';
        document.getElementById('sum-total').textContent = money(quote.total);
        var people = document.getElementById('sum-people');
        if (people) {
            people.textContent = quote.adults + (quote.adults === 1 ? ' adult' : ' adults') + (quote.children ? ', ' + quote.children + (quote.children === 1 ? ' child' : ' children') : '');
        }
    }

    form.addEventListener('input', render);
    form.addEventListener('change', render);
    render();
})();
