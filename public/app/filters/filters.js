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

app.filter('embedUrl', function ( $sce ) {
  return function( embedURL ) {
    return $sce.trustAsResourceUrl( embedURL );
  };
});

app.filter('getYouTubeVideoId', function() {
  return function(yt_url) {

  var regExp = /.*(?:youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=)([^#\&\?]*).*/;
  var match = yt_url.match( regExp );
    console.log(match);

  return ( match && match[1].length == 11) ? match[1] : false;
 }
});
