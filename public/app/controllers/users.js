//
// Users Landing
//
app.controller('UsersCtrl', function ($scope, $rootScope, $http)
{
  // Listen for emits
  $rootScope.$on('delete_user', function( event, data ) {
    $scope.delete_user( data.UsersId );
  });

  $scope.users = [];
  $scope.show_user = {};
  
  // Show client on click.
  $scope.client_show = function (row)
  {
    $scope.show_user = row;   
  }
  
  $scope.randString = function(x) {
    var s = "";
    while(s.length<x&&x>0){
        var r = Math.random();
        s+= (r<0.1?Math.floor(r*100):String.fromCharCode(Math.floor(r*26) + (r>0.5?97:65)));
    }
    return s;
  }

  // Delete a user.
  $scope.delete_user = function ( users_id )
  {
    // Send delete request to server
    $http.post('/api/users/delete/' + users_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.get_users();
    });
  }
  
  // Get the users to display on page.
  $scope.get_users = function ()
  {
    $http.get('/api/users?account_id=' + site.account_id).success(function (json) {
      $scope.users = json.data;
      
      if($scope.users.length)
      {
        $scope.show_user = $scope.users[0];
      }
    });
  }
  
  // Load data for page.
  $scope.get_users();
});

//
// Show one user
//
app.controller('UserViewCtrl', function ($scope, $http, $routeParams) 
{
  $scope.user = { };

  // Get the user to display
  $scope.get_user = function ()
  {
    $http.get('/api/users/' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.user = json.data;
    });
  }
  
  // Load data for page.
  $scope.get_user();
});

//
// Add/Edit a user.
//
app.controller('UserAddEditCtrl', function ($scope, $http, $routeParams, $location, toaster)
{
  $scope.errors = {}
  $scope.ptypes = [];
  $scope.ptypes_selected = {};
  $scope.edit = false;
  $scope.page_title = 'Create New User';
  $scope.button_title = 'Create User';
  var toast_message = 'New user added.';
  var api_endpoint = '/api/users/create?account_id=' + site.account_id;
  
  $scope.fields = {
    UsersFirstName: '',
    UsersLastName: '',
    UsersEmail: '',
    UsersTitle: '',
    UsersInstitution: '',
    AcctUsersLuCandidate: 'No',
    AcctUsersLuMentor: 'No',
    AcctUsersLuReviewer: 'No',
    AcctUsersLuAdmin: 'No'
  }

  // Are we in edit mode?
  if( $routeParams.id )
  {
    // We are in edit mode.
    $scope.edit = true;
    toast_message = 'User has been updated.';

    // API Endpoint
    api_endpoint = '/api/users/update/' + $routeParams.id + '?account_id=' + site.account_id;

    // Get user data
    $http.get('/api/users/' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.fields = json.data;
      // Update page title
      $scope.page_title = 'Edit User: ' + $scope.fields.UsersFirstName + ' ' + $scope.fields.UsersLastName;
      $scope.button_title = 'Edit User';
    });
  }
  
  // Add/update user data on server.
  $scope.submit = function ()
  {
    // Saving.
    $scope.saving = true;
    
    // Clear past error.
    $scope.errors = {}

    // Send request to server
    $http.post( api_endpoint, $scope.fields ).success(function (json) {

      // Error?
      if(! json.status)
      {
        for(var i in json.errors)
        {
          $scope.errors[json.errors[i].field] = json.errors[i].error;
        }
      } else
      {
        $scope.saving = false;
        toaster.pop({ type: 'success', body: toast_message, toasterId: 'toaster-activity' });
        $location.path('/users');
      }
      
    });
  }
});
