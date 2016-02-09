var app = angular.module('app', [
  'ngRoute',
  'datePicker'
]);
// 'ui.bootstrap'

app.run(function($rootScope, $templateCache) {
  // TODO: REMOVE IN PRODUCTION
  // This removes all cached templates so we can make changes in them
  $rootScope.$on('$viewContentLoaded', function() {
    $templateCache.removeAll();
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

});
