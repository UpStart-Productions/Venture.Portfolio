//
// IntervenerCertScoringCtrl: handles the scoring for
// Intervener Certification PType.
//
app.controller('IntervenerCertScoringCtrl', function ($scope, $http)
{
  $scope.close = function()
  {
    $scope.$parent.open_scoring_box = false;
  }
});
