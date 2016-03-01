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
// Add a user.
//
app.controller('UserAddCtrl', function ($scope, $http, $routeParams, $location, toaster)
{
  $scope.errors = {}
  $scope.ptypes = [];
  $scope.ptypes_selected = {};
  $scope.action = 'Create';
  
  $scope.fields = {
    UsersFirstName: '',
    UsersLastName: '',
    UsersEmail: '',
    UsersTitle: '',
    UsersInstitution: '',
    AcctUsersLuCandidate: 'No',
    AcctUsersLuMentor: 'No',
    AcctUsersLuReviewer: 'No',
    AcctUsersLuAdmin: 'No',
    PTypes: []
  }
  
  // Add user user to account.
  $scope.add_user = function () 
  {
    // Saving.
    $scope.saving = true;
    
    // Clear past error.
    $scope.errors = {}
    
    // Add in ptypes
    $scope.fields.PTypes = [];
    for(var i in $scope.ptypes_selected)
    {
      if($scope.ptypes_selected[i])
      {
        $scope.fields.PTypes.push(i);
      }
    }
    
    // Send request to server
    $http.post('/api/users/create?account_id=' + site.account_id, $scope.fields).success(function (json) {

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

        toaster.pop({ type: 'success', body: 'New user added.', toasterId: 'toaster-activity' });

        $location.path('/users');
      }
      
    });
  }
  
  // Load data for this page.
  $scope.refresh = function ()
  {
    $http.get('/api/ptypes?order=PTypesTitle&sort=asc&account_id=' + site.account_id).success(function (json) {
      $scope.ptypes = json.data;
    });
  }
  
  // Load functions on page load.
  if ( $scope.ptypes.length === 0 )
    $scope.refresh();
});

app.controller('UserEditCtrl', function ($scope, $http, $routeParams, $location, toaster)
{
  $scope.action = 'Edit';
});
