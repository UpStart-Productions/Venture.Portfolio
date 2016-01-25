app.config(['$routeProvider', '$locationProvider', function($routeProvider, $locationProvider) {
  
  $routeProvider.

    // /dashboard
    when('/dashboard', {
      templateUrl: '/app/views/dashboard/index.html',
      controller: 'DashboardCtrl'
    }).

    // /users
    when('/users', {
      templateUrl: '/app/views/users/index.html',
      controller: 'UsersCtrl'
    }).

    // /users/view/:id
    when('/users/view/:id', {
      templateUrl: '/app/views/users/view.html',
      controller: 'UserViewCtrl'
    }).
    
    otherwise({ redirectTo: '/' });    
    
  // HTML 5 Mode
  $locationProvider.html5Mode(true);
  
}]); 