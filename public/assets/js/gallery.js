(function () {
    var images = window.TOUR_GALLERY || [];
    if (!images.length) return;

    var index = 0;
    var box = document.getElementById('tour-lightbox');
    var lightboxImg = document.querySelector('[data-gallery-image]');
    var caption = document.querySelector('[data-gallery-caption]');
    var mainImg = document.querySelector('[data-gallery-main-image]');
    var counter = document.querySelector('[data-gallery-counter]');
    var thumbs = document.querySelectorAll('[data-gallery-goto]');

    function show(i, openLightbox) {
        index = (i + images.length) % images.length;

        if (mainImg) {
            mainImg.src = images[index];
        }

        if (counter) {
            counter.textContent = (index + 1) + ' / ' + images.length;
        }

        thumbs.forEach(function (thumb) {
            var thumbIndex = parseInt(thumb.getAttribute('data-gallery-goto') || '0', 10);
            thumb.classList.toggle('is-active', thumbIndex === index);
        });

        if (openLightbox && box && lightboxImg) {
            lightboxImg.src = images[index];
            if (caption) caption.textContent = (index + 1) + ' / ' + images.length;
            box.hidden = false;
            document.body.style.overflow = 'hidden';
        } else if (box && !box.hidden && lightboxImg) {
            lightboxImg.src = images[index];
            if (caption) caption.textContent = (index + 1) + ' / ' + images.length;
        }
    }

    function close() {
        if (!box) return;
        box.hidden = true;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-gallery-slide]').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            show(index + parseInt(btn.getAttribute('data-gallery-slide') || '0', 10), false);
        });
    });

    thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            show(parseInt(thumb.getAttribute('data-gallery-goto') || '0', 10), false);
        });
    });

    document.querySelectorAll('[data-gallery-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (images.length < 2) return;
            show(index, true);
        });
    });

    document.querySelectorAll('[data-gallery-close]').forEach(function (btn) {
        btn.addEventListener('click', close);
    });

    document.querySelectorAll('[data-gallery-prev]').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            show(index - 1, true);
        });
    });

    document.querySelectorAll('[data-gallery-next]').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            show(index + 1, true);
        });
    });

    if (box) {
        box.addEventListener('click', function (event) {
            if (event.target === box) close();
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            show(index - 1, box && !box.hidden);
        }
        if (event.key === 'ArrowRight') {
            show(index + 1, box && !box.hidden);
        }
        if (event.key === 'Escape' && box && !box.hidden) {
            close();
        }
    });

    show(0, false);
})();
