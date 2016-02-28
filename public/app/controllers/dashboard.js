//
// Dashboard Landing
//
app.controller('DashboardCtrl', function ($scope, $rootScope, $http, toaster)
{
  // Get the portfolios for this user.
  $scope.get_portfolios = function ()
  {
    $scope.has_portfolios = false;

    $http.get('/api/portfolios/get_portfolios_for_dashboard?account_id=' + site.account_id).success(function (json) {
      $scope.portfolios = json.data;

      if($scope.portfolios.length)
      {
        $scope.has_portfolios = true;
        /*
        toaster.pop('info', '', '<ul><li>Your dashboards have been loaded.</li></ul>', null, 'trustedHtml');
        */
      }
    });
  }

  // Load data for page.
  $scope.get_portfolios();
});
