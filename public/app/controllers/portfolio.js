//
// Portfolios
//
app.controller('PortfolioCtrl', function ($scope, $http)
{
});

app.controller('PortfolioProgressCtrl', function ($scope, $http)
{
  $scope.get_progress = function()
  {
    $http.get('/api/v1/portfolios/get_portfolio_menu/' + $scope.portfolioid + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio_standards = json.data.data;
      $scope.portfolio_progress_percentage = json.data.PortfolioProgressPercentage;
      $scope.portfolio_has_about_me = json.data.PortfolioHasAboutMePage;
      $scope.portfolio_view_scores = json.data.PortfolioType.PTypesViewScores;
    });
  }
});

app.controller('PortfolioScoresCtrl', function ($scope, $http, $routeParams)
{
  // Load the portfolio data
  $http.get('/api/v1/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
    $scope.portfolio = json.data;
  });

  // Load any scores for this portfolio  
});
