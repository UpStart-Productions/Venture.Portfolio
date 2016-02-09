//
// Users Profile
//
app.controller('UserProfileCtrl', function ($scope, $http, $routeParams)
{
  // Get the user to display
  $scope.get_user = function ()
  {
    $http.get('/api/users/' + $routeParams.id).success(function (json) {
      $scope.user = json.data;
    });
  }

  // Load data for page.
  $scope.get_user();
});
