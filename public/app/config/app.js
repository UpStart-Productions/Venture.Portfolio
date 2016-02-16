var app = angular.module('app', [
  'ngRoute',
  'ui.bootstrap'
]);
// 'ui.bootstrap'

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
  $scope.me = '';

  $scope.refresh_loggedin_user = function()
  {
    // This is where we will do AJAX call to update user
    // in case they change their user data.
    // This functionw ill be ther receiver for a broadcast event.

    // This is where we're also get any other persistenct client data (e.g. standards
    // competencies, etc.)

    // Services might be a good place for this stuff.
  }
});
