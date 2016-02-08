//
// Users Landing
//
app.controller('UsersCtrl', function ($scope, $http) 
{
  $scope.users = [];
  $scope.show_user = {};
  
  // Show client on click.
  $scope.client_show = function (row)
  {
    $scope.show_user = row;   
  }
  
  // Delete a user.
  $scope.delete_user = function (row)
  {
    var cc = confirm('Are you sure you want to delete ' + row.UsersFirstName + ' ' + row.UsersLastName + '?');
    
    if(! cc)
    {
      return false;
    }
    
    // Send delete request to server
    $http.post('/api/users/delete/' + row.UsersId + '?account_id=' + site.account_id).success(function (json) {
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
  
  $scope.add_user = function() {
    alert('You added a user');
  }
  
  // Get the user to display
  $scope.get_user = function ()
  {
    $http.get('/api/users/' + $routeParams.id).success(function (json) {
      $scope.user = json.data;
    });
  }
  
  // Load data for page.
  $scope.get_user();  
  
  
});

//
// Add a user.
//
app.controller('UserAddCtrl', function ($scope, $http, $routeParams, $location) 
{
  $scope.errors = {}
  $scope.ptypes = [];
  $scope.ptypes_selected = {};
  $scope.btn_saving = 'Add User';
  
  $scope.fields = {
    UsersFirstName: 'Bob',
    UsersLastName: 'Sagget',
    UsersEmail: 'bob@cloudmanic.com',
    UsersTitle: 'CEO',
    UsersInstitution: 'Cloudmanic Labs, LLC',
    AcctUsersLuCandidate: 'No',
    AcctUsersLuMentor: 'Yes',
    AcctUsersLuReviewer: 'No',
    AcctUsersLuAdmin: 'Yes',
    PTypes: []
  }
  
  // Add user user to account.
  $scope.add_user = function () 
  {
    // Savings.
    $scope.btn_saving = 'Saving...';
    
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
      
      $scope.btn_saving = 'Add User';
      
      // Error?
      if(! json.status)
      {
        for(var i in json.errors)
        {
          $scope.errors[json.errors[i].field] = json.errors[i].error;
        }
      } else
      {
        $location.path('/users');
      }
      
    });
  }
  
  // Load data for this page.
  $scope.refresh = function ()
  {
    $http.get('/api/ptypes?order=PTypesName&sort=asc&account_id=' + site.account_id).success(function (json) {
      $scope.ptypes = json.data;
    });
  }
  
  // Load functions on page load.
  $scope.refresh();
  
});