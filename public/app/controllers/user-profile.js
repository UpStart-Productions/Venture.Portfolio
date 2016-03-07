//
// Users Profile
//
app.controller('UserProfileCtrl', function ($scope, $http, $routeParams)
{
  $scope.edit = false;

  // Get the user to display
  $scope.get_user = function ()
  {
    $http.get('/api/v1/users/' + $routeParams.id).success(function (json) {
      $scope.user = json.data;
    });
  }

  $scope.edit_user = function()
  {
    $scope.edit = true;
  }

  $scope.cancel_edit = function()
  {
    $scope.edit = false;
  }

  // Load data for page.
  $scope.get_user();
});
