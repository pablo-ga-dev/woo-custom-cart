(function ($) {
    $(function () {
        var $popup = $('#wcc-popup');

        function applyScrollableState() {
            var $items = $popup.find('.wcc-cart-items');

            if (!$items.length) {
                return;
            }

            var itemsEl = $items.get(0);
            var hasOverflow = itemsEl.scrollHeight > itemsEl.clientHeight;
            $items.toggleClass('scrollable', hasOverflow);
        }

        function refreshCart() {
            return $.post(wcc_ajax.ajax_url, { action: 'woo_custom_cart_get', nonce: wcc_ajax.nonce }, function (resp) {
                if (resp && resp.success) {
                    $popup.html(resp.data.html).show();
                    applyScrollableState();
                    if ($('#wcc-overlay').length === 0) {
                        $('body').append('<div id="wcc-overlay"></div>');
                    }
                }
            });
        }

        function openCart() {
            $.post(wcc_ajax.ajax_url, { action: 'woo_custom_cart_get', nonce: wcc_ajax.nonce }, function (resp) {
                if (resp && resp.success) {
                    $popup.html(resp.data.html).show().addClass('is-open');
                    applyScrollableState();
                    $('#wcc-floating-button').addClass('is-hidden');
                    if (typeof resp.data.count !== 'undefined') {
                        $('.wcc-count-badge').text(resp.data.count);
                    }
                    if ($('#wcc-overlay').length === 0) {
                        $('body').append('<div id="wcc-overlay"></div>');
                    }
                } else {
                    alert('No se pudo cargar el carrito.');
                }
            });
        }

        $(document).on('click', '.wcc-open-btn', function (e) { e.preventDefault(); openCart(); });
        $(document.body).on('added_to_cart', function () {
            openCart();
        });
        $(document).on('click', '#wcc-overlay', function () {
            $popup.removeClass('is-open');
            setTimeout(function () {
                $popup.hide().empty();
            }, 200);
            $('#wcc-overlay').remove();
            $('#wcc-floating-button').removeClass('is-hidden');
        });
        $(document).on('click', '.wcc-close', function () { $('#wcc-overlay').click(); });

        $(document).on('click', '.wcc-qty-btn', function () {
            var $wrap = $(this).closest('.wcc-qty');
            var key = $wrap.data('key');
            var $input = $wrap.find('.wcc-qty-input');
            var qty = parseInt($input.val(), 10) || 0;
            var action = $(this).data('action');

            if (action === 'increase') {
                qty += 1;
            } else {
                qty = Math.max(0, qty - 1);
            }

            $input.val(qty);

            $.post(wcc_ajax.ajax_url, {
                action: 'woo_custom_cart_update_qty',
                nonce: wcc_ajax.nonce,
                key: key,
                qty: qty
            }, function (resp) {
                if (resp && resp.success) {
                    $popup.html(resp.data.html).show();
                    applyScrollableState();
                    if (typeof resp.data.count !== 'undefined') {
                        $('.wcc-count-badge').text(resp.data.count);
                    }
                }
            });
        });

        $(document).on('change', '.wcc-qty-input', function () {
            var $wrap = $(this).closest('.wcc-qty');
            var key = $wrap.data('key');
            var qty = parseInt($(this).val(), 10) || 0;

            $.post(wcc_ajax.ajax_url, {
                action: 'woo_custom_cart_update_qty',
                nonce: wcc_ajax.nonce,
                key: key,
                qty: qty
            }, function (resp) {
                if (resp && resp.success) {
                    $popup.html(resp.data.html).show();
                    applyScrollableState();
                    if (typeof resp.data.count !== 'undefined') {
                        $('.wcc-count-badge').text(resp.data.count);
                    }
                }
            });
        });

        $(document).on('click', '.wcc-remove-item', function () {
            var key = $(this).data('key');
            if (!key) {
                var $wrap = $(this).closest('.wcc-item-meta').find('.wcc-qty');
                key = $wrap.data('key');
            }

            $.post(wcc_ajax.ajax_url, {
                action: 'woo_custom_cart_remove_item',
                nonce: wcc_ajax.nonce,
                key: key
            }, function (resp) {
                if (resp && resp.success) {
                    $popup.html(resp.data.html).show();
                    applyScrollableState();
                    if (typeof resp.data.count !== 'undefined') {
                        $('.wcc-count-badge').text(resp.data.count);
                    }
                }
            });
        });

        $(window).on('resize', applyScrollableState);

        if (parseInt(wcc_ajax.open_on_load, 10) === 1) {
            openCart();
        }
    });
})(jQuery);
