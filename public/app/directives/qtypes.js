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
    controller: function ($scope, $http, toaster) {
      $scope.answers = {}
      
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
