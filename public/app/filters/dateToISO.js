//
// Convert to date object.
//
app.filter('dateToISO', function() {
  return function(input) {

    if ( typeof input === 'undefined' )
    {
      return '';
    }

    input = new Date(input).toISOString();
    return input;
  };
});
