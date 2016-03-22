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

app.filter('videoEmbedUrl', function ( $sce ) {
  return function( videoURL ) {
    return $sce.trustAsResourceUrl( videoURL );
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
