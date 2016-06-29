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

    // Check for scores for this portfolio
    $scope.ptypes_id = $scope.portfolio.PTypesId;
    $scope.portfolio_id = $routeParams.portfolio;
    $scope.check_for_scores();
  });

  $scope.check_for_scores = function()
  {
    // Load any scores for this portfolio
    $http.get('/api/v1/artifactscores/check_for_scores/' + $scope.portfolio_id + '?account_id=' + site.account_id).success(function (json) {
      if ( json.data.length > 0 )
      {

        $scope.has_scores = true;
        $scope.get_score_data_for_portfolio();
      } else {
        $scope.has_scores = false;
      }
    });
  }

  $scope.get_score_data_for_portfolio = function()
  {
    $http.get('/api/v1/artifactscores/get_scores_for_portfolio/' + $scope.portfolio_id + '/' + $scope.ptypes_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.data = json.data;
    });
  }
});
