//
// Messages
//
app.controller('MessagesCtrl', function ($scope, $http, $routeParams)
{
  $scope.select_recipients = false;
  $scope.view_messages = true;

  $scope.toggle_recipients = function( state )
  {
    if ( state == 'open' )
    {
      $scope.select_recipients = true;
      $scope.view_messages = false;
    } else {
      $scope.select_recipients = false;
      $scope.view_messages = true;
    }
  }

  $scope.save_recipients = function()
  {
    $scope.toggle_recipients('close');
  }
});
