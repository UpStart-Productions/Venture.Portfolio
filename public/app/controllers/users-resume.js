//
// Users Resume
// This controller gets, renders, and updates user resume question like:
// About Me, Who do I Serve...anything an account owner puts into the
// PType Resume Questions section.
//
app.controller('UsersResumeCtrl', function ($scope, $http, $routeParams)
{
  $scope.edit_mode = false;

  // Load the portfolio type data.
  $http.get('/api/v1/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
    $scope.portfolio = json.data;
  });

  $scope.toggle_edit = function()
  {
    $scope.edit_mode = ! $scope.edit_mode;
  }
});
