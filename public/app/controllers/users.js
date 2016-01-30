//
// Users Landing
//
app.controller('UsersCtrl', function ($scope, $http) 
{
  $scope.users = [];
  
  // Get the users to display on page.
  $scope.get_users = function ()
  {
    $http.get('/api/users').success(function (json) {
      $scope.users = json.data;
    });
  }
  
  // Load data for page.
  $scope.get_users();
});

//
// Show one user
//
app.controller('UserViewCtrl', function ($scope, $http, $routeParams) 
{
  $scope.user = { };
  
  $scope.add_user = function() {
    alert('You added a user');
  }
  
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