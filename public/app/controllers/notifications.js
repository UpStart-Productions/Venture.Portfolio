//
// Notifications
//
app.controller('NotificationsCtrl', function ($scope, $http, $routeParams, $rootScope)
{
  $scope.has_notifications = false;

  $scope.get_notifications = function()
  {
    $http.get('/api/v1/notifications?order=NotificationsCreatedAt&sort=asc&account_id=' + site.account_id).success(function (json) {
      $scope.notifications = json.data;

      if($scope.notifications.length)
      {
        $scope.has_notifications = true;
        angular.forEach($scope.notifications, function(n) {
          if ( n.NotificationsHasRead == 'No' )
          {
            $rootScope.new_notifications++;
          }
        });
      }

    });
  }

  $scope.get_notifications();
});
