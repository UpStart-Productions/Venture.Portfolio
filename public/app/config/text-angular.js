//
// textAngular toolbar options. See...
// https://github.com/fraywing/textAngular/wiki/Setting-Defaults
//
app.config(['$provide', function( $provide ) {
  $provide.decorator('taOptions', ['$delegate', function(taOptions)
  {
    taOptions.toolbar = [
      ['p', 'h2', 'h3', 'quote'],
      ['bold', 'italics', 'underline', 'ul', 'ol'],
      ['insertLink']
    ];

    return taOptions;
  }]);
}]);
