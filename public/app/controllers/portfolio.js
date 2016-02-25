//
// Portfolios
//
app.controller('PortfolioCtrl', function ($scope, $http)
{
  $scope.standards = [
    'Foundations',
    'Development of Learners',
    'Collaboration',
    'Instructional Planning',
    'Instructional Strategies'
  ]
});

app.controller('PortfolioProgressCtrl', function ($scope, $http)
{
  $scope.get_progress = function( portfolio_id )
  {
    $http.get('/api/portfolios/get_portfolio_progress/' + $scope.portfolioid + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio_standards = json.data.data;
      $scope.portfolio_progress_percentage = json.data.PortfolioProgressPercentage;
    });
  }
});
