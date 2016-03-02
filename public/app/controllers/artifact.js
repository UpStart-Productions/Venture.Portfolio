//
// Artifacts - View
//
app.controller('ArtifactCtrl', function ($scope, $http, $routeParams, $location)
{
  $scope.artifact = {}  
  $scope.portfolio = {}
  $scope.artifacts = []
  
  // Create new artifact
  $scope.create_new = function ()
  {
    // Send request and get the new id.
    $http.post('/api/artifacts/create' + '?account_id=' + site.account_id, { ArtifactsTitle: 'New Artifact', ArtifactsStandardId: $routeParams.section, ArtifactsPortfolioId: $routeParams.portfolio }).success(function (json) {
      $location.path('/portfolios/artifact-edit/' + $routeParams.portfolio + '/' + json.data.Id);
    });
  }
  
  // Get data 
  $scope.get_artifact = function()
  {
    $scope.pdfURL = '/app/PSOTrainingSchedule.pdf';
    
    $scope.documents = [
      { docType: 'video', docURL: 'https://www.youtube.com/embed/pQu3dufotPM?rel=0' },
      { docType: 'pdf', docURL: 'http://5c2cabd466efc6790a0a-6728e7c952118b70f16620a9fc754159.r37.cf1.rackcdn.com/cms/PSO_Training_Schedule_3247.pdf' },
      { docType: 'pdf', docURL: '/app/PSOTrainingSchedule.pdf' },
      { docType: 'image', docURL: '/app/mac.png' }
    ];
    
    // Load the portfilio
    $http.get('/api/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio = json.data;
    });
    
    // Load the artifacts
    $http.get('/api/artifacts' + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifacts = json.data;      
    });
    
    // Load the artifact for the page (we do this instead of feeding off the call above because a get_by_id is likely to include more data)
    $http.get('/api/artifacts/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifact = json.data;      
    });    
  }

  // Load page data
  $scope.get_artifact();
});

//
// Artifacts - Add / Edit
//
app.controller('ArtifactAddEditCtrl', function ($scope, $http, $routeParams, $location, Upload)
{
  $scope.standards = [];
  $scope.artifact = {}  
  $scope.portfolio = {}
  $scope.artifacts = []
  $scope.artifact_documents = []   
  $scope.uploading_files = [];
    
  // For multiple files:
  $scope.uploadFiles = function (files) 
  {  
    // Loop through the files and upload them.
    if(files && files.length) 
    {        
      for(var i = 0; i < files.length; i++) 
      {
        // Add to the list of files we are uploading in the UI.
        files[i].progress = 0;
        $scope.uploading_files.push(files[i]);
        
        // Upload file
        Upload.upload({
          url: '/api/media/upload_file/artifacts',
          data: { file: files[i] },
          index: i 
        }).then(function (resp) 
        {          
          // Add send AJAX request to server to store this.
          $http.post('/api/artifacts/add_media', { MediaId: resp.data.data.Id, ArtifactsId: $routeParams.section }).success(function (json) {
            $scope.load_documents();
          });
          
          $scope.uploading_files.splice(resp.config.index, 1);
        }, function (resp) 
        {
          console.log('Error status: ' + resp.status);
        }, function (evt) 
        {
          var progressPercentage = parseInt(100.0 * evt.loaded / evt.total);
          $scope.uploading_files[evt.config.index].progress = progressPercentage;
        });          
      }
    }
  }   
  
  // Auto save
  $scope.save = function ()
  {
    $http.post('/api/artifacts/update/' + $routeParams.section + '?account_id=' + site.account_id, $scope.artifact).success(function (json) {
      //console.log(json);
    });
  }
  
  // Load the page data.
  $scope.load_data = function ()
  {
    // Get standards
    $http.get('/api/standards' + '?order=StandardsTitle&account_id=' + site.account_id).success(function (json) {
      $scope.standards = json.data;
      //$scope.fields.ArtifactsStandardId = $scope.standards[0].StandardsId;      
    });
    
    // Load the portfilio
    $http.get('/api/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio = json.data;
    });
    
    // Load the artifacts
    $http.get('/api/artifacts' + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifacts = json.data;      
    });  
    
    // Load the artifact for the page (we do this instead of feeding off the call above because a get_by_id is likely to include more data)
    $http.get('/api/artifacts/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifact = json.data;      
    });    
  }
  
  // Load documents
  $scope.load_documents = function ()
  {
    // Load the artifact media
    $http.get('/api/artifacts/get_media/' + $routeParams.section + '?order=ArtifactMediaLuCreatedAt&sort=asc' + '&account_id=' + site.account_id).success(function (json) {
      $scope.artifact_documents = json.data;      
    });     
  }
  
  // Load data.
  $scope.load_data();
  $scope.load_documents();
});
