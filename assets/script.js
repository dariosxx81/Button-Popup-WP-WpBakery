jQuery(document).ready(function ($) {
    // We attach the event to the document but delegate to the trigger/close classes
    // This isn't strictly necessary with jQuery(document).ready but good practice if content is loaded dynamically (ajax)
    // However, for simplicity and typical WPBakery usage, standard click handlers might suffice, 
    // but delegation is safer for elements that might be re-rendered or multiple instances.

    // Toggle Popup
    $(document).on('click', '.whatsapp-popup-trigger', function (e) {
        e.preventDefault();

        // Find the specific popup wrapper and window related to this button
        var $wrapper = $(this).closest('.whatsapp-popup-wrapper');
        var $popup = $wrapper.find('.whatsapp-popup-window');

        if ($popup.hasClass('active')) {
            closePopup($popup);
        } else {
            // Optional: Close other open popups
            $('.whatsapp-popup-window.active').each(function () {
                closePopup($(this));
            });
            openPopup($popup);
        }
    });

    // Close Button
    $(document).on('click', '.whatsapp-popup-close', function () {
        var $popup = $(this).closest('.whatsapp-popup-window');
        closePopup($popup);
    });

    // Close on click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.whatsapp-popup-wrapper').length) {
            // Close all active popups
            $('.whatsapp-popup-window.active').each(function () {
                closePopup($(this));
            });
        }
    });

    function openPopup($popup) {
        $popup.show();
        // Small timeout to allow display:block to apply before adding active class for transition
        setTimeout(function () {
            $popup.addClass('active');
        }, 10);
    }

    function closePopup($popup) {
        $popup.removeClass('active');
        // Wait for transition to finish before hiding
        setTimeout(function () {
            if (!$popup.hasClass('active')) {
                $popup.hide();
            }
        }, 300);
    }
});
