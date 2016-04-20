//
// Directive for displaying qtypes throughout the app.
//
app.directive('qtypes', function() {
  
  return {
    restrict: 'EA',
    
    scope: { 
      type: '@',
      ptype: '@',
      disabled: '=',
      artifactid: '@',
      userid: '='
    },
    
    templateUrl: '/app/directives/qtypes/index.html',
    
    // Constroller for the directive.
    controller: function ($scope, $http, $interval, toaster, Upload) {
      $scope.files = []
      $scope.answers = {}
      $scope.uploading_files = []
      
      // Watch for file drag and drop
      $scope.$watch('files', function () {
        console.log($scope.files);
        console.log('asdf');
        $scope.uploadFiles($scope.files);
      });
      
/*
      $interval(function () {
        console.log($scope.files);
      }, 100);
*/
      
      
      // For multiple files:
      $scope.uploadFiles = function (files, QTypesId, QAnswersId, QTypesType)
      {
        if(typeof $scope.answers[QTypesId] != "undefined")
        {
          $scope.answers[QTypesId].QAnswersValues.image = { value: 'Uploading' }
        }
        
        // Is this a delete call?
        if(files == 'delete')
        {
          $scope.answers[QTypesId].QAnswersValues.image = { url: '', name: '', id: '' }
          $scope.qtype_change(QTypesId, QAnswersId, QTypesType);
          return true;
        }
        
        // Loop through the files and upload them.
        if(files && files.length)
        {
          for( var i = 0; i < files.length; i++ )
          {
            // Add to the list of files we are uploading in the UI.
            files[i].progress = 0;
            $scope.uploading_files.push(files[i]);
      
            // Upload file
            Upload.upload({
              url: '/api/v1/media/upload_file/other',
              data: { file: files[i] },
              index: i
            }).then(function (qfiles)
            {
              $scope.answers[QTypesId].QAnswersValues.image = { url: qfiles.data.data.Url, name: qfiles.data.data.Name, id: qfiles.data.data.Id }
              
              // Store file.
              $scope.qtype_change(QTypesId, QAnswersId, QTypesType);
              
/*
              // Add send AJAX request to server to store this.
              $http.post('/api/v1/artifacts/add_media', { MediaId: resp.data.data.Id, ArtifactsId: $routeParams.artifactid }).success(function (json) {
                toaster.pop({ type: 'success', body: 'Document uploaded.', toasterId: 'toaster-activity' });
                $scope.load_documents();
                $scope.update_portfolio_status();
              });
              $scope.uploading_files.splice(resp.config.index, 1);
*/
            }, function (resp)
            {
              //console.log(resp);
            }, function (evt)
            {
/*
              var progressPercentage = parseInt(100.0 * evt.loaded / evt.total);
              $scope.uploading_files[evt.config.index].progress = progressPercentage;
*/
      
              /*
              if ( evt.loaded == evt.total )
              {
                console.log('processing...');
                $scope.uploading_files[evt.config.index].processing = true;
              }
              */
            });
          }
        }
      }      
      
      // On change. This is where we do all of our
      // answer saving. Blank answers are created already
      // by the answers_check method below.
      $scope.qtype_change = function (QTypesId, QAnswersId, QTypesType)
      {
        // Deal with any special cases like...
        // Videos
        switch ( QTypesType )
        {
          case 'video':
            var media_obj = helpers.format_video_embed( $scope.answers[QTypesId].QAnswersValues.value );
            $scope.answers[QTypesId].QAnswersValues.value = media_obj.embed_url;
            break;
        }

        var post = {
          QAnswersValues: $scope.answers[QTypesId].QAnswersValues,
          account_id: site.account_id
        }
        
        // Send update to server.
        $http.post('/api/v1/qanswers/update/' + QAnswersId, post).success(function (json) {
          toaster.pop({ type: 'success', body: $scope.type + ' saved.', toasterId: 'toaster-activity' });
        });        
      }
      
      // Check answers to see if we need to create them
      $scope.answers_check = function (QTypesId)
      {
        $http.get('/api/v1/qanswers?col_QAnswersQTypesId=' + QTypesId + '&col_QAnswersUserId=' + site.user_id + '&account_id=' + site.account_id + '&col_QAnswersArtifactsId=' + $scope.artifactid).success(function (json)
        {
          if(! json.data.length)
          {
            var post = {
              QAnswersQTypesId: QTypesId,
              QAnswersUserId: site.user_id,
              account_id: site.account_id,
              QAnswersValues: $scope.answers[QTypesId],
              QAnswersArtifactsId: 0
            }
            
            if($scope.type == 'Artifacts')
            {              
              post.QAnswersArtifactsId = $scope.artifactid;
            }
            
            $http.post('/api/v1/qanswers/create', post).success(function (json) {
              $scope.answers_check(QTypesId);
            });
          } else
          {
            $scope.answers[json.data[0].QAnswersQTypesId] = json.data[0];
          }
        });
      }

      // Load the questions
      $scope.load_questions = function ()
      {        
        $http.get('/api/v1/qtypes/?col_QTypesWhich=' + $scope.type + '&col_QTypesPTypesId=' + $scope.ptype + '&order=QTypesOrder&sort=asc' + '&account_id=' + site.account_id).success(function (json) 
        {
          $scope.questions = json.data; 
          
          for(var i = 0; i < json.data.length; i++)
          {
            var value = '';
            var values = [];            
            
            if(typeof json.data[i].Values == 'object')
            {          
              for(var k = 0; k < json.data[i].Values.length; k++)
              {
                values[k] = 'No';
              }
            
              if(values.length)
              {
                value = json.data[i].Values[0];
              }
            } 
           
            $scope.answers_check(json.data[i].QTypesId);
            $scope.answers[json.data[i].QTypesId] = { other: '',  value: value, values: values }
          }                 
        });
      } 

      // Data to load on start.
      $scope.$watch('artifactid', function(value) {
        if(value.length)
        { 
          $scope.load_questions();
        }
      });
    }
  };  
  
});
