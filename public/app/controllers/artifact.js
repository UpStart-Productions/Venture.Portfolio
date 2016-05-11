//
// Artifacts - View
//
app.controller('ArtifactCtrl', function ($scope, $http, $routeParams, $timeout, $location, $rootScope)
{
  $scope.artifact = {}
  $scope.portfolio = {}
  $scope.artifacts = []
  $scope.selected_artifact = null;
  $scope.has_artifacts = true;
  $scope.selected_standard = $routeParams.section;
  $scope.open_scoring_box = false;
  $scope.open_comment_box = false;

  // Editing
  $scope.user_can_edit = false;

  // Scoring
  $scope.user_can_score = true;

  // Commenting
  $scope.user_can_comment = true;

  // Listen for emits
  $rootScope.$on('delete_artifact', function(event, data) {
    $http.post('/api/v1/artifacts/delete/' + data.Id + '?account_id=' + site.account_id, {}).success(function(json) {
      $scope.get_artifacts();
    });
  });

  // Toggle scoring
  $scope.scoring_toggle = function ()
  {
    if($scope.open_scoring_box == false)
    {
      $scope.open_scoring_box = true;
    } else
    {
      $scope.open_scoring_box = false;
    }
  }

  // Get standards
  $scope.get_standards = function( ptypeid )
  {
    $http.get('/api/v1/standards/get_standards/' + ptypeid + '?account_id=' + site.account_id).success(function (json) {
      $scope.standards = json.data;
    });
  }

  // Create new artifact
  $scope.create_new = function ()
  {
    // Send request and get the new id.
    $http.post('/api/v1/artifacts/create' + '?account_id=' + site.account_id, { ArtifactsTitle: 'New Artifact', ArtifactsStandardId: $routeParams.section, ArtifactsPortfolioId: $routeParams.portfolio }).success(function (json) {
      console.log(json);
      $location.path('/portfolios/artifact-edit/' + $routeParams.portfolio + '/' + json.data.ArtifactsId);
    });
  }

  // Get artifacts for standard
  $scope.get_artifacts = function()
  {
    // Load the portfolio data
    $http.get('/api/v1/portfolios/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
      $scope.portfolio = json.data;

      $scope.get_standards( $scope.portfolio.PortfoliosPTypeId );

      // Can this user even view this portfolio?
      if ( $scope.me.UsersId !== $scope.portfolio.PortfoliosUserId)
      {
        $http.get('/api/v1/portfolios/is_user_assigned/' + $routeParams.portfolio + '?account_id=' + site.account_id).success(function (json) {
          if ( json.data.IsAssigned == false )
          {
            window.location = 'dashboard';
          }
        });
      }

      // Can this user edit this artifact or add a new one?
      var portfolio_status = $scope.portfolio.PortfoliosStatus;
      if (
          $scope.me.UsersId == $scope.portfolio.PortfoliosUserId &&
          (
            portfolio_status == 'In Progress' ||
            portfolio_status == 'Completed' ||
            portfolio_status == 'Not Started'
          )
         )
      {
        $scope.user_can_edit = true;
      }

      // If this user can score the artifact, get the plugin.
      if ( $scope.user_can_score == true && $scope.portfolio.PTypesScoringId > 0 )
      {
        // Get scoring plugin data
        $http.get('/api/v1/scoringplugins?col_ScoringPluginsId=' + $scope.portfolio.PTypesScoringId + '&account_id=' + site.account_id ).success(function (json)
        {
          $scope.scoring_plugin = json.data[0];
          $scope.plugin_path = 'app/views/scoring/' + $scope.scoring_plugin.ScoringPluginsFile + '/template.html';
        });

        // Return the scoring template file to our ng-include directive.
        $scope.get_scoring_template = function()
        {
          $timeout(function() {
            return $scope.plugin_path;
          }, 3000);
        }
      }
    });

    // Load the standard data
    $http.get('/api/v1/standards/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.standard = json.data;
    });

    // Load the artifacts for the standard page.
    $http.get('/api/v1/artifacts/get_artifacts_for_standard/' + $routeParams.portfolio + '/' + $routeParams.section + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifacts = json.data;

      if ( $scope.artifacts.length == 0 )
      {
        $scope.has_artifacts = false;
      }

      // Load up the first artifact in the list for this standard
      // if we weren't passed an artifactid
      // Load artifact data if we're passed an artifactid
      if ( $routeParams.artifactid )
      {
        $scope.get_artifact( $routeParams.artifactid );
        $scope.selected_artifact = $routeParams.artifactid;
      } else {
        if ( $scope.artifacts.length > 0 )
        {
          $scope.get_artifact( $scope.artifacts[0].ArtifactsId );
          $scope.selected_artifact = $scope.artifacts[0].ArtifactsId;
        }
      }
    });
  }

  $scope.get_artifact = function( artifact_id )
  {
    $scope.selected_artifact = artifact_id;

    // Load the artifact for the page (we do this instead of feeding off the call above because a get_by_id is likely to include more data)
    $http.get('/api/v1/artifacts/' + artifact_id + '?account_id=' + site.account_id).success(function (json) {
      $scope.artifact = json.data;
      // Emit to let our messages panel know which messages to load.
      $timeout(function() {
        $rootScope.$emit('load_messages', { ArtifactsId: $scope.artifact.ArtifactsId });
      }, 1000);
    });

    // Load the artifact media
    $http.get('/api/v1/artifacts/get_media/' + artifact_id + '?order=ArtifactMediaLuCreatedAt&sort=asc' + '&account_id=' + site.account_id).success(function (json) {
      $scope.artifact_documents = json.data;
    });
  }

  // Load page data
  $scope.get_artifacts();
});
