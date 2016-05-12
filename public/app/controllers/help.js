//
// Help Controller
//
app.controller('HelpCtrl', function ($scope, $http, $routeParams, $timeout, toaster, $rootScope)
{
  $scope.submit = function()
  {
    $http.post('/api/v1/contact/create?account_id=' + site.account_id, {
      'ContactBody': $scope.contact_body
    }).success(function (json)
    {
      // Stuff goes here!!
    });
    console.log( $scope.contact_body );
  }

  $scope.get_contact_entries = function()
  {
    $http.get('/api/v1/contact/get?account_id=' + site.account_id).success(function (json)
    {
      console.log(json.data);
    });
  }

  $scope.get_contact_entries();
});
