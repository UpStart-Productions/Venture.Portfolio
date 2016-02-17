//
// common.js - controllers used throughout the site
//

//
// ModalDeleteCtrl - Controller for delete modal window
//
app.controller('ModalDeleteCtrl', function ( $scope, $uibModal, $log )
{
  $scope.open = function ( item_type, item_id ) {
    $scope.item_obj = {
      item_type: item_type,
      item_id: item_id
    }

    var modalInstance = $uibModal.open({
      animation: true,
      templateUrl: '/app/views/common/modals/modal-delete.html',
      controller: 'ModalInstanceCtrl',
      size: 'lg',
      resolve: {
        item_obj: function () {
          return $scope.item_obj;
        }
      }
    });
  };

});

//
// ModalUserSelectCtrl - Controller for displaying user search/select modal.
//
app.controller('ModalUserSelectCtrl', function ( $scope, $uibModal, $log )
{
  $scope.open = function ( user_type ) {
    // user_type = candidate, mentor, admin, account-owner, reviewer, all
    $scope.item_obj = {
      user_type: user_type
    }

    var modalInstance = $uibModal.open({
      animation: true,
      templateUrl: '/app/views/common/modals/modal-user-select.html',
      controller: 'ModalInstanceCtrl',
      size: 'lg',
      resolve: {
        item_obj: function () {
          return $scope.item_obj;
        }
      }
    });
  };

});

//
// ModalInstanceCtrl - General Modal Controller
//
app.controller('ModalInstanceCtrl', function ($scope, $uibModalInstance, item_obj) {
  $scope.item_type = item_obj.item_type;
  $scope.user_type_text = item_obj.user_type;
    if ( item_obj.user_type == 'all' )
      $scope.user_type_text = 'from all users';

  $scope.cancel = function () {
    $uibModalInstance.dismiss('cancel');
  };

  $scope.delete = function () {
    console.log('Deleting a ' + item_obj.item_type + ' with id of ' + item_obj.item_id + '.');
  };

  $scope.save_selected_users = function() {

  };
});

//
// DatepickerCtrl - Controller for datepicker popups
//
app.controller('DatepickerCtrl', function ($scope) {
  $scope.today = function() {
    $scope.dt = new Date();
  };
  $scope.today();

  $scope.clear = function() {
    $scope.dt = null;
  };

  $scope.open = function( which_picker )
  {
    console.log(which_picker);
    $scope[which_picker].opened = true;
  }
});
