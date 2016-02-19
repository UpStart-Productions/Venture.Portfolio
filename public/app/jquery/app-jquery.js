var app_jquery = {};

app_jquery.init = function()
{
  // Change row color on checkbox click
  $('body').on('click', '.toggle-row-class', function() {
    var $this = $(this);
    if ( $this.is(':checked') )
    {
      $this.closest('tr').addClass('highlight-row');
    } else {
      $this.closest('tr').removeClass('highlight-row');
    }
  });
}
