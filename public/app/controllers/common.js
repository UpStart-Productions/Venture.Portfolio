//
// common.js - controllers used throughout the site
//

//
// ModalDeleteCtrl - Controller for delete modal window
//
app.controller('ModalDeleteCtrl', function ( $scope, $modal ) 
{
  $scope.open = function( itemId, itemType )
  {
    console.log(itemType);
    var modalInstance = $modal.open({
      itemType: itemType,
      templateUrl: '/app/views/common/modals/modal-delete.html',
      controller: 'ModalInstanceCtrl'
    });
  }
});

app.controller('ModalInstanceCtrl', function( $scope, $modalInstance )
{
  $scope.ok = function () {
    $modalInstance.close();
  };

  $scope.cancel = function () {
    $modalInstance.dismiss('cancel');
  };
});
