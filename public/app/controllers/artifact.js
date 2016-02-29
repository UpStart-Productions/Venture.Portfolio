//
// Artifacts
//
app.controller('ArtifactCtrl', function ($scope, $http)
{

  $scope.get_artifact = function()
  {
    $scope.pdfURL = '/app/PSOTrainingSchedule.pdf';
    $scope.documents = [
      { docType: 'video', docURL: 'https://www.youtube.com/embed/pQu3dufotPM?rel=0' },
      { docType: 'pdf', docURL: 'http://5c2cabd466efc6790a0a-6728e7c952118b70f16620a9fc754159.r37.cf1.rackcdn.com/cms/PSO_Training_Schedule_3247.pdf' },
      { docType: 'pdf', docURL: '/app/PSOTrainingSchedule.pdf' },
      { docType: 'image', docURL: '/app/mac.png' }
    ];
  }

  $scope.get_artifact();
});
