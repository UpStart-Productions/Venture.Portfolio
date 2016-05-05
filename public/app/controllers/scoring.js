//
// Generic controller to handle all scoring plugins
//
app.controller('ScoringCtrl', function ($scope, $http)
{
  $scope.post = {}
  
  // Submit a new score.
  $scope.submit = function ()
  {    
    // Send post data.
    $http.post('/api/v1/artifactsores/score/' + $scope.artifact.ArtifactsId, $scope.post).success(function (json) {
      if(json.status)
      {
        $scope.close();
      }
    });
  }  
  
  // Close scoring box
  $scope.close = function()
  {
    $scope.$parent.open_scoring_box = false;
  }
});
