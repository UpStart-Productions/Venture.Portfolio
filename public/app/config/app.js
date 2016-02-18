var app = angular.module('app', [
  'ngRoute',
  'ui.bootstrap'
]);

app.run(function($rootScope, $templateCache) {
  // TODO: REMOVE IN PRODUCTION
  // This removes all cached templates so we can make changes in them
  $rootScope.$on('$viewContentLoaded', function() {
    //$templateCache.removeAll();
  });
});

//
// CONSTANTS
//
app.constant( 'CONSTANTS', {
  tplDir: 'app/views/common/templates/'
});

//
// Site wide controller.
//
app.controller('SiteWideCtrl', function ($scope, $rootScope, $http) {
  // This is where the user object will be
  $rootScope.me = {};
  $scope.standards = {};
  $rootScope.competencies = {};

  $scope.refresh_loggedin_user = function()
  {
    // This is where we will do AJAX call to update user
    // in case they change their user data.
    // This functionw will be ther receiver for a broadcast event.

    // This is where we're also get any other persistenct client data (e.g. standards
    // competencies, etc.)

    // The Angular way is to put these in services but then we'd have to
    // inject the service any time we wanted to use the data. Not a big
    // deal but thinking rootScope is simpler.

    // Get me object
    $http.get('/api/users/me/' + site.account_id).success(function (json) {
      $rootScope.me = json.data;
      $scope.$broadcast( 'me_loaded' );
    });

    // Get standards object
    /*
    $http.get('/api/users/' + site.user_id).success(function (json) {
      $scope.me = json.data;
    });

    // Get competencies object
    $http.get('/api/users/' + site.user_id).success(function (json) {
      $rootScope.me = json.data;
    });
    */
  }

  $scope.refresh_loggedin_user();
});
