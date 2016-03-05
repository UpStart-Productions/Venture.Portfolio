//
// Artifacts - View
//
app.controller('ArtifactCtrl', function ($scope, $http, $routeParams, $location, $rootScope)
{
  $scope.artifact = {}  
  $scope.portfolio = {}
  $scope.artifacts = []
  $scope.selected_artifact = null;
  
  // Listen for emits
  $rootScope.$on('delete_artifact', function(event, data) {
    $http.post('/api/artifacts/delete/' + $routeParams.section + '?account_id=' + site.account_id, {})
  });  
  
  // Create new artifact
  $scope.create_new = function ()
  {
    // Send request and get the new id.
    $http.post('/api/artifacts/create' + '?account_id=' + site.account_id, { ArtifactsTitle: 'New Artifact', ArtifactsStandardId: $routeParams.section, ArtifactsPortfolioId: $routeParams.portfolio }).success(function (json) {
      $location.path('/portfolios/artifact-edit/' + $routeParams.portfolio + '/' + json.data.Id);
    });
  }
  
  // Get artifacts for standard
  $scope.get_artifacts = function()
  {    
    // Load the portfolio data
    $http.get('/api/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio = json.data;
    });
    
    // Load the standard data
    $http.get('/api/standards/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.standard = json.data;
    });

    // Load the artifacts for the standard page.
    $http.get('/api/artifacts/get_artifacts_for_standard/' + $routeParams.portfolio + '/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifacts = json.data;

      // Load up the first artifact in the list for this standard
      // if we weren't passed an artifactid
      // Load artifact data if we're passed an artifactid
      if ( $routeParams.artifactid )
      {
        $scope.get_artifact( $routeParams.artifactid );
        $scope.selected_artifact = $routeParams.artifactid;
      } else {
        $scope.get_artifact( $scope.artifacts[0].ArtifactsId );
        $scope.selected_artifact = $scope.artifacts[0].ArtifactsId;
      }
    });
  }

  $scope.get_artifact = function( artifact_id )
  {
    $scope.selected_artifact = artifact_id;
    
    // Load the artifact for the page (we do this instead of feeding off the call above because a get_by_id is likely to include more data)
    $http.get('/api/artifacts/' + artifact_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifact = json.data;      
    });   
    
    // Load the artifact media
    $http.get('/api/artifacts/get_media/' + artifact_id + '?order=ArtifactMediaLuCreatedAt&sort=asc' + '&account_id=' + site.account_id).success(function (json) {
      $scope.artifact_documents = json.data;      
    });     
  }

  // Load page data
  $scope.get_artifacts();
});

//
// Artifacts - Add / Edit
//
app.controller('ArtifactAddEditCtrl', function ($scope, $http, $routeParams, $location, Upload, toaster, $timeout)
{
  $scope.standards = []
  $scope.competencies = []  
  $scope.artifact = {}  
  $scope.portfolio = {}
  $scope.artifacts = []
  $scope.artifact_documents = []   
  $scope.uploading_files = []
  $scope.competencies_list = []
  $scope.selected_competency = 0;
    
  // Watch for file drag and drop
  $scope.$watch('files', function () {
    $scope.uploadFiles($scope.files);
  });      
    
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
            toaster.pop({ type: 'success', body: 'Saved.', toasterId: 'toaster-activity' });            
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
    // Add in the Competencies
    $scope.artifact.Competencies = [];
    
    for(var i in $scope.competencies_list)
    {
      $scope.artifact.Competencies.push($scope.competencies_list[i].CompetenciesId);
    }
    
    // Send ajax call to the server
    $http.post('/api/artifacts/update/' + $routeParams.section + '?account_id=' + site.account_id, $scope.artifact).success(function (json) {
      toaster.pop({ type: 'success', body: 'Saved.', toasterId: 'toaster-activity' });
    });
  }
  
  // Add competency
  $scope.save_competency = function (row)
  {    
    if(! $scope.selected_competency)
    {
      return false;
    }
    
    $scope.competencies_list.push({ CompetenciesTitle: $scope.selected_competency.CompetenciesTitle, CompetenciesId: $scope.selected_competency.CompetenciesId });
    
    $scope.save();
  }
  
  // Delete Document
  $scope.delete_document = function (index, row)
  {
    $scope.artifact_documents.splice(index, 1);

    $http.post('/api/artifactmedialu/delete/' + row.ArtifactMediaLuId + '?account_id=' + site.account_id).success(function (json) {
      toaster.pop({ type: 'success', body: 'Saved.', toasterId: 'toaster-activity' });      
    });  
  }

  // Delete competency
  $scope.delete_competency = function (index)
  {
    $scope.competencies_list.splice(index, 1);
    $scope.save();    
  }
  
  // Custom filter for competencies
  $scope.filter_competencies = function() 
  {
    return function(row) 
    {
      for(var i in $scope.competencies_list)
      {
        if($scope.competencies_list[i].CompetenciesId == row.CompetenciesId)
        {
          return false;
        }
      }
            
      return true;
    };
  };  
  
  // Standard change.
  $scope.standard_change = function ()
  {
    $scope.competencies_list = [];
    $scope.save();
  }
  
  // Load the page data.
  $scope.load_data = function ()
  {
    // Get standards
    $http.get('/api/standards' + '?order=StandardsTitle&account_id=' + site.account_id).success(function (json) {
      $scope.standards = json.data;      
    });
    
    // Get competencies
    $http.get('/api/competencies?order=CompetenciesTitle&sort=asc&account_id=' + site.account_id).success(function (json) {
      $scope.competencies = json.data;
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
    
    // Load the competencies assigned to this page.
    $http.get('/api/artifactscompetlu?order=CompetenciesTitle&sort=asc&col_ArtifactsCompetLuArtifactId=' + $routeParams.section + '&account_id=' + site.account_id).success(function (json) {
      
      $scope.competencies_list = [];
      
      for(var i in json.data)
      {
        $scope.competencies_list.push({ CompetenciesTitle: json.data[i].CompetenciesTitle, CompetenciesId: json.data[i].CompetenciesId });        
      }
            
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
