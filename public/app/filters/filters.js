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

app.filter('youtubeEmbedUrl', function ( $sce ) {
  return function( videoURL ) {
    return $sce.trustAsResourceUrl( videoURL );
  };
});
