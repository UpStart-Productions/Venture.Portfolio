//
// Directive for displaying qtypes throughout the app.
//
app.directive('qtypes', function() {
  
  return {
    restrict: 'EA',
    
    scope: { 
      type: '@',
      ptype: '@',
      disabled: '='
    },
    
    templateUrl: '/app/directives/qtypes/index.html',
    
    // Constroller for the directive.
    controller: function ($scope, $http) {

      $scope.answers = {}

      // On change.
      $scope.qtype_change = function (QTypesId, QAnswersId)
      {        
        var post = {
          QAnswersValues: $scope.answers[QTypesId].QAnswersValues,
          account_id: site.account_id
        }
        
        // Send update to server.
        $http.post('/api/v1/qanswers/update/' + QAnswersId, post).success(function (json) {
          //console.log(json);
        });        
      }
      
      // Check answers to see if we need to create them
      $scope.answers_check = function (QTypesId)
      {
        $http.get('/api/v1/qanswers?col_QAnswersQTypesId=' + QTypesId + '&col_QAnswersUserId=' + site.user_id + '&account_id=' + site.account_id).success(function (json)
        {
          if(! json.data.length)
          {
            var post = {
              QAnswersQTypesId: QTypesId,
              QAnswersUserId: site.user_id,
              account_id: site.account_id,
              QAnswersValues: $scope.answers[QTypesId]
            }
            
            $http.post('/api/v1/qanswers/create', post).success(function (json) {
              $scope.answers_check(QTypesId);
            });
          } else
          {
            
            console.log(QTypesId);
            console.log(json.data[0]);
            
            $scope.answers[json.data[0].QAnswersQTypesId] = json.data[0];
            
            console.log($scope.answers);
          }
        });
      }

      // Load the questions
      $scope.load_questions = function ()
      {
        $http.get('/api/v1/qtypes/?col_QTypesWhich=Artifacts&col_QTypesPTypesId=' + $scope.ptype + '&order=QTypesOrder&sort=asc' + '&account_id=' + site.account_id).success(function (json) 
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
      $scope.load_questions();
    }
  };  
  
});