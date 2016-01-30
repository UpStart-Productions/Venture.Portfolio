app.config(['$routeProvider', '$locationProvider', function($routeProvider, $locationProvider) {
  
$routeProvider.

  // DASHBOARDS - once we get roles in place, we can probably shorten all this to one route.
  // /dashboard/:role
  // These are just in pace now for nav purposes.
  // /dashboard
  when('/dashboard', {
    templateUrl: '/app/views/dashboard/whatever-my-role-is.html',
    controller: 'DashboardCtrl'
  }).

  // /dashboard/candidate
  when('/dashboard/candidate', {
    templateUrl: '/app/views/dashboard/candidate.html',
    controller: 'DashboardCtrl'
  }).

  // /dashboard/mentor
  when('/dashboard/mentor', {
    templateUrl: '/app/views/dashboard/mentor.html',
    controller: 'DashboardCtrl'
  }).

  // /dashboard/reviewer
  when('/dashboard/reviewer', {
    templateUrl: '/app/views/dashboard/reviewer.html',
    controller: 'DashboardCtrl'
  }).

  // /dashboard/account-owner
  when('/dashboard/account-owner', {
    templateUrl: '/app/views/dashboard/account-owner.html',
    controller: 'DashboardCtrl'
  }).

  // /dashboard/admin
  when('/dashboard/admin', {
    templateUrl: '/app/views/dashboard/admin.html',
    controller: 'DashboardCtrl'
  }).

  // End DASHBOARDS

  // /portfolios
  when('/portfolios', {
    templateUrl: '/app/views/portfolios/section.html',
    controller: 'PortfoliosCtrl'
  }).

  // /portfolios/view
  // section is analogous to Standard
  when('/portfolios/view/:id/:section', {
    templateUrl: '/app/views/portfolios/section.html',
    controller: 'PortfoliosCtrl'
  }).

  // /portfolio-manager
  when('/portfolio-manager', {
    templateUrl: '/app/views/portfolios/portfolio-manager.html',
    controller: 'PortfolioMngrCtrl'
  }).
  when('/portfolio-add-edit', {
    templateUrl: '/app/views/portfolios/portfolio-add-edit.html',
    controller: 'PortfolioMngrCtrl'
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

  // Admin Specific Routes

  // /accounts 
  when('/admin/account-manager', {
    templateUrl: '/app/views/admin/account-manager.html',
    controller: 'AccountsCtrl'
  }).
  when('/admin/account-add-edit', {
    templateUrl: '/app/views/admin/account-add-edit.html',
    controller: 'AccountsCtrl'
  }).

  otherwise({ redirectTo: '/' });    

// HTML 5 Mode
$locationProvider.html5Mode(true);
  
}]); 