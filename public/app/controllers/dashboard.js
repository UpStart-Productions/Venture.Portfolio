//
// Dashboard Landing
//
app.controller('DashboardCtrl', function ($scope, $rootScope, $http, toaster)
{
  // Who are we?
  $scope.$on('me_loaded', function (event, args) {
    $scope.me = $scope.$parent.me;
  });

  // Get the portfolios for this user.
  $scope.get_portfolios = function ()
  {
    $scope.has_portfolios = false;

    $http.get('/api/portfolios/get_portfolios_for_dashboard?account_id=' + site.account_id).success(function (json) {
      $scope.portfolios = json.data;

      if($scope.portfolios.length)
      {
        $scope.has_portfolios = true;

        toaster.pop('success', '', 'Saved', null, 'trustedHtml');
      }
    });
  }

  // Load data for page.
  $scope.get_portfolios();
});
