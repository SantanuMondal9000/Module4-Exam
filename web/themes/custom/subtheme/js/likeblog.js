(function ($, Drupal, once) {
  Drupal.behaviors.likeButton = {
    attach: function (context, settings) {
      once('likeButton', '#like-btn', context).forEach(function (element) {
        var $btn = $(element);
        var nid = $btn.data('nid');

        $btn.on('click', function (e) {
          e.preventDefault();
          var $thisBtn = $(this);
          console.log("buggg");
          $thisBtn.prop('disabled', true).text('Liked');
          var $removeBtn = $thisBtn
            .closest('.participate-action-area')
            .find('.participate-remove-btn'); 
          $removeBtn.prop('disabled', false);
          $.get('/session/token')
            .done(function (token) {
              $.ajax({
                url: '/blog-like',
                type: 'POST',
                dataType: 'json',
                headers: { 'X-CSRF-Token': token },
                data: { nid: nid },
                success: function (res) {
                  if (res.status === 'success' || res.status === 'already') {
                    console.log("success");
                    $("#like-count").text(res.likes)
                  } else {
                    alert(res.message || 'Error');
                  }
                },
                error: function () {
                  alert('Request failed.');
                }
              });
            })
            .fail(function () {
              alert('Could not get CSRF token.');
            });
        });
      });

    }
  };
})(jQuery, Drupal, once);
