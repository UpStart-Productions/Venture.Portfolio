app.config(['$routeProvider', '$locationProvider', function($routeProvider, $locationProvider) {
  
$routeProvider.

  // DASHBOARDS - once we get roles in place, we can probably shorten all this to one route.
  // /dashboard/:role
  // These are just in pace now for nav purposes.
  // /dashboard
/*
  when('/dashboard', {
    templateUrl: '/app/views/dashboard/whatever-my-role-is.html',
    controller: 'DashboardCtrl'
  }).
*/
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

  // /portfolios/overview - The overview screen for
  // an individual portfolio
  // NOTE: :portfolio_type could be title or id
  when('/portfolios/overview/:portfolio_type', {
    templateUrl: '/app/views/portfolios/overview.html',
    controller: 'PortfolioOverviewCtrl'
  }).

  //
  // PORTFOLIOS: these are routes that candidates will use
  //             to create their portfolios
  //
  // /portfolios/artifact - Puts us in the artifact view
  // at either the Standard level or takes us to an individual
  // artifact.
  // NOTE: section is analogous to Standard
  // NOTE: :portfolio could be title or could be id.
  // NOTE: :section could be title (standard) or id.
  when('/portfolios/artifact/:portfolio/:section', {
    templateUrl: '/app/views/portfolios/section.html',
    controller: 'PortfolioCtrl'
  }).
  when('/portfolios/artifact/edit/:artifact_id', {
    templateUrl: '/app/views/portfolios/section-add-edit.html',
    controller: 'PortfolioCtrl'
  }).
  when('/portfolios/artifact/add', {
    templateUrl: '/app/views/portfolios/section-add-edit.html',
    controller: 'PortfolioCtrl'
  }).

  //
  // PORTFOLIO TYPES: these are routes that account owners will use
  //                  to create portfolio types.
  //
  // /portfolio-manager: Account Owner
  when('/portfolio-types/portfolio-manager', {
    templateUrl: '/app/views/portfolio-types/portfolio-manager.html',
    controller: 'PortfolioTypeMngrCtrl'
  }).
  
  when('/portfolio-types/portfolio-add-edit', {
    templateUrl: '/app/views/portfolio-types/portfolio-add-edit.html',
    controller: 'PortfolioTypeAddEditCtrl'
  }).
  
  when('/portfolio-types/portfolio-add-edit/:id', {
    templateUrl: '/app/views/portfolio-types/portfolio-add-edit.html',
    controller: 'PortfolioTypeAddEditCtrl'
  }).  
  
  when('/portfolio-types/standards-competencies-add-edit/:id', {
    templateUrl: '/app/views/portfolio-types/standards-competencies-add-edit.html',
    controller: 'PortfolioStandardsCompetenciesCtrl'
  }).
  
  when('/portfolio-types/artifact-elements-add-edit/:id', {
    templateUrl: '/app/views/portfolio-types/artifact-elements-add-edit.html',
    controller: 'PortfolioArtifactElementMngrCtrl'
  }).
  
  when('/portfolio-types/portfolio-view/:ptype_id', {
    templateUrl: '/app/views/portfolio-types/portfolio-view.html',
    controller: 'PortfolioTypeViewCtrl'
  }).

  // /users
  when('/users', {
    templateUrl: '/app/views/users/users-list.html',
    controller: 'UsersCtrl'
  }).

  // /users/add
  when('/users/add', {
    templateUrl: '/app/views/users/user-add-edit.html',
    controller: 'UserAddCtrl'
  }).

  // /users/profile/:id
  when('/users/profile/:id', {
    templateUrl: '/app/views/users/user-profile.html',
    controller: 'UserProfileCtrl'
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

  // File Manager
  when('/files', {
    templateUrl: '/app/views/files/file-manager.html',
    controller: 'FilesCtrl'
  }).

  // Help and Tutorials
  when('/help', {
    templateUrl: '/app/views/help/index.html',
    controller: ''
  }).

  otherwise({ redirectTo: '/' });    

// HTML 5 Mode
$locationProvider.html5Mode(true);
  
}]);
