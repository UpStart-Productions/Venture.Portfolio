//
// File Manager
//
app.controller('FilesCtrl', function ($scope, $http, $routeParams)
{
  // See if we have a me object
  $scope.show_user = function()
  {
    console.log( $scope.$parent.me );
  }
});
