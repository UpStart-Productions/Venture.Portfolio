//
// Notifications
//
app.controller('NotificationsCtrl', function ($scope, $http, $routeParams, $rootScope)
{
  $scope.has_notifications = false;

  // Listen for emits
  $rootScope.$on('refresh_notifications', function() {
    $scope.get_notifications();
  });

  $scope.get_notifications = function()
  {
    $http.get('/api/v1/notifications?order=NotificationsCreatedAt&sort=desc&account_id=' + site.account_id).success(function (json) {
      // Reset to zero
      // TODO: we may need to refactor this at some point
      $rootScope.new_notifications = 0;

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
