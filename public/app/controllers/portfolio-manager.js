//
// Portfolio Manager
//
app.controller('PortfolioTypeMngrCtrl', function ($scope, $http, $rootScope)
{
  $scope.ptypes = [];

  // Listen for delete
  $rootScope.$on('delete_portfolio', function(event, data) 
  {    
    // Send delete request to server
    $http.post('/api/v1/ptypes/delete/' + data.Id + '?account_id=' + site.account_id).success(function (json) {
      $scope.refresh();
    });
  });

  // Get ptypes
  $scope.refresh = function ()
  {
    // Get pytypes
    $http.get('/api/v1/ptypes?order=PTypesTitle&sort=asc&account_id=' + site.account_id).success(function (json) {
      $scope.ptypes = json.data;
    });    
  }
  
  $scope.refresh();

});

//
// Add View.
//
app.controller('PortfolioTypeAddEditCtrl', function ($scope, $http, $location, toaster, $routeParams)
{
  $scope.errors = {}
  $scope.edit = false;

  // Starter data.
  $scope.fields = {
    PTypesTitle: '',
    PTypesBody: '',
    PTypesScoringId: '0',
    PTypesStartDate: '',
    PTypesEndDate: '',
    PTypesMentor: false,
    PTypesViewScores: false,
    PTypesSharing: false
  }
  
  // Are we in edit mode?
  if($routeParams.id)
  {
    // We are in edit mode.
    $scope.edit = true;

    // Get data on server.
    $http.get('/api/v1/ptypes/' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.fields = json.data;
      
      // Update page title
      $scope.page_title = 'Update Portfolio Type: ' + $scope.fields.PTypesTitle;

      // Becuase the stupid ui has buttons.
      if($scope.fields.PTypesMentor == 'Yes')
      {
        $scope.fields.PTypesMentor = true;
      } else
      {
        $scope.fields.PTypesMentor = false;        
      }
      
      if($scope.fields.PTypesViewScores == 'Yes')
      {
        $scope.fields.PTypesViewScores = true;
      } else
      {
        $scope.fields.PTypesViewScores = false;        
      }
      
      if($scope.fields.PTypesSharing == 'Yes')
      {
        $scope.fields.PTypesSharing = true;
      } else
      {
        $scope.fields.PTypesSharing = false;        
      }            
    });
  } else {
    $scope.page_title = 'Create New Portfolio Type';
  }
  
  // Submit.
  $scope.submit = function ()
  {
    // Clear past errors
    $scope.errors = {}

    // Figure out url
    if(! $scope.edit)
    {
      var url = '/api/v1/ptypes/create?account_id=' + site.account_id;
      var toaster_message = 'New portfolio type has been created.';
      var return_path = '/portfolio-types/portfolio-manager';
    } else
    {
      var url = '/api/v1/ptypes/update/' + $routeParams.id + '?account_id=' + site.account_id;
      var toaster_message = 'Portfolio type has been updated.';
      var return_path = '/portfolio-types/portfolio-manager';
      var return_path = '/portfolio-types/portfolio-view/' + $routeParams.id;
    }
    
    // Send data to server.
    $http.post(url, $scope.fields).success(function (json) {

      // Deal with errors. 
      if(! json.status)
      {
        for(var i = 0; i < json.errors.length; i++)
        {
          $scope.errors[json.errors[i].field] = json.errors[i].error;
        }
      } else
      {
        toaster.pop({ type: 'success', body: toaster_message, toasterId: 'toaster-activity' });
        $location.path( return_path );
      }

    });
  }
});

//
// Manage Standards and Competencies.
//
app.controller('PortfolioStandardsCompetenciesCtrl', function ($scope, $http, $routeParams)
{
  $scope.errors = {}
  $scope.standards = [];
  $scope.new_standard = '';
  $scope.new_competency = '';
  $scope.active_competency = false;
  $scope.new_competencies_error = '';
  $scope.competencies = [];
  
  // Submit new standard
  $scope.new_standard_submit = function ()
  {
    $scope.errors = {}
    
    $http.post('/api/v1/standards/create?account_id=' + site.account_id, { StandardsPTypesId: $routeParams.id, StandardsTitle: $scope.new_standard }).success(function (json) {
      
      // Deal with errors. 
      if(! json.status)
      {
        for(var i = 0; i < json.errors.length; i++)
        {
          $scope.errors[json.errors[i].field] = json.errors[i].error;
        }
      } else
      {   
        $scope.new_standard = '';  
        $scope.refresh_standards();
      }      
    });
  }
  
  // Update standards
  $scope.update_standards = function (row)
  {
    // Send request to server.    
    $http.post('/api/v1/standards/update/' + row.StandardsId + '?account_id=' + site.account_id, { StandardsTitle: row.StandardsTitle }).success(function (json) {
      
      // Deal with errors. 
      if(! json.status)
      {
        row.StandardsTitle_error = json.errors[0].error;
      } else
      {     
        $scope.refresh_standards();
      }
      
    });
  }
  
  // Delete a standard.
  $scope.standard_delete = function (row)
  {
    // Send delete request to server
    $http.post('/api/v1/standards/delete/' + row.StandardsId + '?account_id=' + site.account_id).success(function (json) {
      $scope.active_competency = false;
      $scope.refresh_standards();
    });
  }
  
  // Add new competency
  $scope.add_competency = function ()
  {
    $scope.new_competencies_error = '';
    
    // Send request to server.    
    $http.post('/api/v1/competencies/create?account_id=' + site.account_id, { CompetenciesStandardsId: $scope.active_competency.StandardsId, CompetenciesTitle: $scope.new_competency }).success(function (json) {
      
      // Deal with errors. 
      if(! json.status)
      {
        $scope.new_competencies_error = json.errors[0].error;
      } else
      {   
        $scope.new_competency = '';  
        $scope.refresh_competencies();
      }      
    });    
  }
  
  // Update update_competency
  $scope.update_competency = function (row)
  {
    // Send request to server.    
    $http.post('/api/v1/competencies/update/' + row.CompetenciesId + '?account_id=' + site.account_id, { CompetenciesTitle: row.CompetenciesTitle }).success(function (json) {
      
      // Deal with errors. 
      if(! json.status)
      {
        row.CompetenciesTitle_error = json.errors[0].error;
      } else
      {     
        $scope.refresh_competencies();
      }
      
    });
  }
  
  // Delete a competency.
  $scope.competency_delete = function (row)
  {
    // Send delete request to server
    $http.post('/api/v1/competencies/delete/' + row.CompetenciesId + '?account_id=' + site.account_id).success(function (json) {
      $scope.refresh_competencies();
    });
  }  
  
  // Set active active competency
  $scope.set_active_competency = function (row)
  {
    $scope.new_competencies_error = '';
    $scope.active_competency = row;
    $scope.refresh_competencies();
  }
  
  // Refresh Competencies
  $scope.refresh_competencies = function ()
  {
    // Get the competencies from the API.
    $http.get('/api/v1/competencies?order=CompetenciesOrder&sort=asc&&col_CompetenciesStandardsId=' + $scope.active_competency.StandardsId + '&account_id=' + site.account_id).success(function (json) {
      $scope.competencies = json.data;
    });
  }  
  
  // Refresh standards
  $scope.refresh_standards = function ()
  {
    $http.get('/api/v1/standards?order=StandardsOrder&sort=asc&col_StandardsPTypesId=' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.standards = json.data;           
    });    
  }
  
  // Get portfolio data on server.
  $http.get('/api/v1/ptypes/' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
    $scope.portfolio = json.data;           
  });
  
  // Refresh data.
  $scope.refresh_standards();  
});

//
// Portfolio Artifact Element Mngr Ctrl
//
app.controller('PortfolioArtifactElementMngrCtrl', function ($scope, $http, $routeParams, CONSTANTS)
{
  $scope.errors = {}
  $scope.portfolio = {}

  $scope.questionTypes = CONSTANTS.questionTypes;

  $scope.new = {
    ArtifactExtraElementsPTypesId: $routeParams.id,
    ArtifactExtraElementsLabel: '',
    ArtifactExtraElementsType: '',
    ArtifactExtraElementsValues: ''
  }

  // Add a new element
  $scope.add_new_artifact_extra_elements = function ()
  {
    $scope.errors = {}

    $http.post('/api/v1/artifactextraelements/create?account_id=' + site.account_id, $scope.new).success(function (json) {

      // Deal with errors.
      if(! json.status)
      {
        for(var i = 0; i < json.errors.length; i++)
        {
          $scope.errors[json.errors[i].field] = json.errors[i].error;
        }
      } else
      {
        $scope.new = {
          ArtifactExtraElementsPTypesId: $routeParams.id,
          ArtifactExtraElementsLabel: '',
          ArtifactExtraElementsType: '',
          ArtifactExtraElementsValues: ''
        }

        $scope.refresh_artifactextraelements();
      }
    });
  }

  // Get the refresh_artifactextraelements data.
  $scope.refresh_artifactextraelements = function ()
  {
    $http.get('/api/v1/artifactextraelements?order=ArtifactExtraElementsLabel&sort=asc&col_ArtifactExtraElementsPTypesId=' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
      $scope.artifactextraelements = json.data;
    });
  }

  // Update the Artifactextraelement
  $scope.update_artifactextraelement = function (row)
  {
    // Send request to server.
    $http.post('/api/v1/artifactextraelements/update/' + row.ArtifactExtraElementsId + '?account_id=' + site.account_id, { ArtifactExtraElementsLabel: row.ArtifactExtraElementsLabel, ArtifactExtraElementsType: row.ArtifactExtraElementsType, ArtifactExtraElementsValues: row.ArtifactExtraElementsValues  }).success(function (json) {

      // Deal with errors.
      if(! json.status)
      {
        for(var i = 0; i < json.errors.length; i++)
        {
          row['error_' + json.errors[i].field] = json.errors[i].error;
        }
      } else
      {
        $scope.refresh_artifactextraelements();
      }

    });
  }

  // Delete a artifactextraelements.
  $scope.artifactextraelements_delete = function (row)
  {
    // Send delete request to server
    $http.post('/api/v1/artifactextraelements/delete/' + row.ArtifactExtraElementsId + '?account_id=' + site.account_id).success(function (json) {
      $scope.refresh_artifactextraelements();
    });
  }

  // Get portfolio data on server.
  $http.get('/api/v1/ptypes/' + $routeParams.id + '&account_id=' + site.account_id).success(function (json) {
    $scope.portfolio = json.data;
  });

  // Load data on page load.
  $scope.refresh_artifactextraelements();
});
