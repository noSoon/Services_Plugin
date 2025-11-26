jQuery(document).ready(function($) {
    $('#load-more-services').on('click', function() {
        var button = $(this);
        var paged = button.data('paged');
        var nonce = loadMoreServices.nonce;
        var nextPage = paged + 1;
        $.ajax({
            url: loadMoreServices.ajaxurl,
            type: 'POST',
            data: {
                action: 'load_more_services',
                nonce: nonce,
                paged: nextPage
            },
            success: function(response) {
                if (response) {
                    $('.services-grid').append(response);
                    button.data('paged', nextPage);
                    button.text('Load More');
                } else {
                    button.text('No more services...');
                    button.prop('disabled', true);
                }
            },
            error: function() {
                button.text('Something went wrong...');
            }
        });
    });
});
