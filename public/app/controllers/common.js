//
// common.js - controllers used throughout the site
//

//
// ModalDeleteCtrl - Controller for delete modal window
//
app.controller('ModalCtrl', function ( $scope, $log )
{
  $scope.showDeleteModal = 'false';
  $scope.toggleModal = function( type, item, id ) {
    if ( type === 'delete' )
    {
      $log.info( type + ' ' + item );
      $log.info($scope);

      $scope.showDeleteModal = 'true';
    }
  };
});
