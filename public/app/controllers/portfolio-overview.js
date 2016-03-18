//
// Portfolio Overview
// Handles: views/portfolios/overview.html
//
app.controller('PortfolioOverviewCtrl', function ($scope, $http, $routeParams)
{
  $scope.active_tab = {
    messages: true
  }
  $scope.portfolio_user_id = null;

  // Get portfolio data: standards, competencies, completion, etc.
  $scope.get_portfolio_data = function ()
  {
    $http.get('/api/v1/portfolios/get_portfolio_menu/' + $routeParams.portfolio_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio_data = json.data;
      $scope.portfolio_user_id = json.data.PortfolioType.PortfoliosUserId;
    });

    $scope.portfolio_id = $routeParams.portfolio_id;
  }

  $scope.get_portfolio_data();
});
