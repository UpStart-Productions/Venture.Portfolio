var app = angular.module('app', [ ]);

//
// Login Controller
//
app.controller('AuthLoginCtrl', function ($scope, $http) 
{
  $scope.error_msg = false;
  
  $scope.fields = {
    UsersEmail: '',
    UsersPassword: ''
  }
  
  // Login.
  $scope.login_submit = function ()
  {    
    $http.post('/login_post', $scope.fields).success(function (json) {

      if(json.status)
      {
        $scope.error_msg = false;
        window.location = 'dashboard';
      } else
      {
        $scope.error_msg = true;        
      }

    });
  }

});