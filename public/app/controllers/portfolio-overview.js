//
// Portfolio Overview
// Handles: views/portfolios/overview.html
//
app.controller('PortfolioOverviewCtrl', function ($scope, $rootScope, $http, $routeParams, $timeout)
{
  $scope.active_tab = {
    messages: true
  }
  $scope.portfolio_user_id = null;
  $scope.user_can_submit_for_review = false;

  $timeout(function() {
    $rootScope.$broadcast('load_messages');
  }, 1000);

  $scope.$on('user_submitted_portfolio', function(event, data) {
    $scope.user_can_submit_for_review = false;
  });

  // Get portfolio data: standards, competencies, completion, etc.
  $scope.get_portfolio_data = function ()
  {
    $http.get('/api/v1/portfolios/get_portfolio_menu/' + $routeParams.portfolio_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio_data = json.data;
      $scope.portfolio_user_id = json.data.PortfolioType.PortfoliosUserId;

      // Can we submit this portfolio for review?
      var portfolio_status = $scope.portfolio_data.PortfolioType.PortfoliosStatus;
      if (
          $scope.me.UsersId == $scope.portfolio_user_id &&
          ( portfolio_status == 'In Progress' || portfolio_status == 'Completed' || portfolio_status == 'Reopened for Editing' )
         )
      {
        $scope.user_can_submit_for_review = true;
      }
    });

    $scope.portfolio_id = $routeParams.portfolio_id;
  }

  $scope.get_portfolio_data();
});
