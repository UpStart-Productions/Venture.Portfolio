//
// Messages
//
app.controller('MessagesCtrl', function ($scope, $http, $routeParams, toaster)
{
  $scope.select_recipients = false;
  $scope.has_recips = false;
  $scope.has_messages = false;
  $scope.selected_recips = {};
  $scope.replybox = [];

  $scope.me = $scope.$parent.me;

  $scope.save_recipients = function()
  {
    $scope.select_recipients = false;
  }

  //
  // Get our possible message recipients
  //
  $scope.get_recipients = function()
  {
    $http.get('/api/v1/messages/get_my_recipients?account_id=' + site.account_id).success(function (json) {
      $scope.recips = json.data;

      if($scope.recips.length)
      {
        $scope.has_recips = true;
      }
    });
  }

  $scope.get_messages = function()
  {
    $http.get('/api/v1/messages/get_messages/0/10?account_id=' + site.account_id).success(function (json) {
      $scope.messages = json.data;

      if($scope.messages.length)
      {
        $scope.has_messages = true;
      }
    });
  }

  //
  // Send our message
  //
  $scope.send_message = function()
  {
    var fields = {
      MessageRecipients: [9,5,2],
      MessagesPTypeId: '',
      MessagesArtifactId: '',
      MessagesTitle: '',
      MessagesBody: $scope.messagebox,
      MessagesReplyToId: ''
    };

    // Send delete request to server
    $http.post('/api/v1/messages/send?account_id=' + site.account_id, fields).success(function (json) {
      $scope.get_messages();
      toaster.pop({ type: 'success', body: 'Your message has been sent.', toasterId: 'toaster-activity' });
    });
  }

  $scope.send_reply = function( message_id, index, data )
  {
    var message_body = $scope.replybox[index];
    $scope.replybox[index] = '';

    var fields = {
      MessageRecipients: [],
      MessagesBody: message_body,
      MessagesReplyToId: message_id
    };

    data.Replies.push({
      MediaUrl: $scope.me.MediaUrl,
      MessagesBody: message_body,
      UsersFirstName: $scope.me.UsersFirstName,
      UsersLastName: $scope.me.UsersLastName
    });

    // Send delete request to server
    $http.post('/api/v1/messages/send?account_id=' + site.account_id, fields).success(function (json) {
      toaster.pop({ type: 'success', body: 'Your message has been sent.', toasterId: 'toaster-activity' });
    });
  }

  $scope.get_recipients();
  $scope.get_messages();
});

// configure moment relative time
moment.locale('en', {
  relativeTime: {
    future: "in %s",
    past: "%s ago",
    s: "a moment",
    m: "a minute",
    mm: "%d minutes",
    h: "an hour",
    hh: "%d hours",
    d: "a day",
    dd: "%d days",
    M: "a month",
    MM: "%d months",
    y: "a year",
    yy: "%d years"
  }
});
