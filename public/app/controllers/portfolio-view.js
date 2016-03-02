//
// Portfolio Manager View Controller
//
app.controller('PortfolioTypeViewCtrl', function ($scope, $http, $rootScope, $routeParams, toaster)
{

});

app.controller('PortfolioTypeViewUsersCtrl', function ($scope, $http, $rootScope, $routeParams, toaster)
{
  $scope.has_candidates = false;
  $scope.has_reviewers = false;
  $scope.has_mentors = false;

  $scope.get_candidates = function()
  {
    $http.get( '/api/ptypes/get_candidates_for_ptype/' + $routeParams.ptype_id + '?account_id=' + site.account_id, $scope.fields ).success(function (json) {
      $scope.candidates = json.data;
      if ( json.data.length > 0 )
        $scope.has_candidates = true;
    });
  }

  $scope.get_mentors = function()
  {
    $http.get( '/api/ptypes/get_mentors_for_ptype/' + $routeParams.ptype_id + '?account_id=' + site.account_id, $scope.fields ).success(function (json) {
      $scope.mentors = json.data;
      if ( json.data.length > 0 )
        $scope.has_mentors = true;
    });
  }

  $scope.get_reviewers = function()
  {
    $http.get( '/api/ptypes/get_reviewers_for_ptype/' + $routeParams.ptype_id + '?account_id=' + site.account_id, $scope.fields ).success(function (json) {
      $scope.reviewers = json.data;
      if ( json.data.length > 0 )
        $scope.has_reviewers = true;
    });
  }

  $scope.get_candidates();
  $scope.get_mentors();
  $scope.get_reviewers();

  $rootScope.$on( 'refresh_candidates', function (event, args) {
    $scope.get_candidates();
  });
  $rootScope.$on( 'refresh_mentors', function (event, args) {
    $scope.get_mentors();
  });
  $rootScope.$on( 'refresh_reviewers', function (event, args) {
    $scope.get_reviewers();
  });
});
