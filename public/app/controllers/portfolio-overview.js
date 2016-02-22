//
// Portfolio Overview
// Handles: views/portfolios/overview.html
//
app.controller('PortfolioOverviewCtrl', function ($scope, $http)
{
  $scope.active_tab = {
    messages: true
  }

  // Get standards and competencies
  $scope.refresh_standards = function ()
  {
    $http.get('/api/standards?order=StandardsOrder&sort=asc&col_StandardsPTypesId=' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.standards = json.data;
    });
  }
});
