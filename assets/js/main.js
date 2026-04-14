/**
 * Ropa Deportiva CL - JS principal
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        // Animacion fade-in al scroll
        var $cards = $('.rdcl-product-card');
        if ('IntersectionObserver' in window && $cards.length) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            $cards.each(function () {
                this.style.opacity = '0';
                this.style.transform = 'translateY(20px)';
                this.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(this);
            });
        }

        // Smooth scroll en anchors
        $('a[href^="#"]').on('click', function (e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({ scrollTop: target.offset().top - 80 }, 400);
            }
        });
    });
})(jQuery);
