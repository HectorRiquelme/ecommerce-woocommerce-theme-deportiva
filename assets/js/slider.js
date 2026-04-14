/**
 * Slider productos relacionados
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        $('.rdcl-slider-wrapper').each(function () {
            var $wrapper = $(this);
            var $track = $wrapper.find('.rdcl-slider-track');
            var $prev = $wrapper.find('.rdcl-slider-btn.prev');
            var $next = $wrapper.find('.rdcl-slider-btn.next');

            var scrollStep = function () {
                return $track.width() * 0.8;
            };

            $next.on('click', function () {
                $track.animate({ scrollLeft: $track.scrollLeft() + scrollStep() }, 350);
            });
            $prev.on('click', function () {
                $track.animate({ scrollLeft: $track.scrollLeft() - scrollStep() }, 350);
            });

            // Autoplay opcional (cada 5s)
            var autoplay = setInterval(function () {
                var maxScroll = $track[0].scrollWidth - $track.width();
                if ($track.scrollLeft() >= maxScroll - 5) {
                    $track.animate({ scrollLeft: 0 }, 500);
                } else {
                    $next.trigger('click');
                }
            }, 5000);

            $wrapper.on('mouseenter', function () {
                clearInterval(autoplay);
            });
        });
    });
})(jQuery);
