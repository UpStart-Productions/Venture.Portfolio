//
// Help Controller
//
app.controller('HelpCtrl', function ($scope, $http, $routeParams, $timeout, toaster, $rootScope)
{
  $scope.message_success = false;
  $scope.submit = function()
  {
    $http.post('/api/v1/contact/create?account_id=' + site.account_id, {
      'ContactBody': $scope.contact_body
    }).success(function (json)
    {
      $scope.message_success = true;
      $scope.contact_body = null;
    });
  }
});

//
// HelpContactListCtrl
//
app.controller('HelpContactListCtrl', function ($scope, $http, $routeParams, $timeout, toaster, $rootScope)
{
  $scope.get_contact_entries = function()
  {
    $http.get('/api/v1/contact/get?account_id=' + site.account_id).success(function (json)
    {
      $scope.messages = json.data;
    });
  }

  $scope.get_contact_entries();
});
