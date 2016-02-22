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
  $scope.open = function ( user_type, attach_to ) {
    // user_type = all, candidates, mentors, reviewers, admins
    // attach_to = ptype, candidate
    $scope.item_obj = {
      user_type: user_type,
      attach_to: attach_to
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
app.controller('ModalInstanceCtrl', function ($scope, $rootScope, $uibModalInstance, item_obj) {
  $scope.item_type = item_obj.item_type;
  $scope.user_type_text = item_obj.user_type;
  if ( item_obj.attach_to == 'ptype' )
  {
    $scope.user_attach_type = 'Select';
  } else if ( item_obj.attach_to == 'candidate' ) {
    $scope.user_attach_type = 'Assign';
  }
  if ( item_obj.user_type == 'all' )
    $scope.user_type_text = 'from all users';

  $scope.cancel = function () {
    $uibModalInstance.dismiss('cancel');
  };

  $scope.delete = function () 
  {  
    switch( item_obj.item_type ) 
    {
      case 'user':
        $rootScope.$emit('delete_user', { UsersId: item_obj.item_id });
      break;
      
      default:
        $rootScope.$emit('delete_' + item_obj.item_type, { Id: item_obj.item_id });      
      break;
    }

    // Close the delete modal.
    $uibModalInstance.close();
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

//
// TopNavCtrl - Controller for nav bar menu items.
//
app.controller('TopNavCtrl', function ($scope) {

  $scope.$on('me_loaded', function (event, args) {
    $scope.me = $scope.$parent.me;

    var user_types = [];
    if ( $scope.me.IsCandidate == 'Yes' )
      user_types.push('Candidate');

    if ( $scope.me.IsMentor == 'Yes' )
      user_types.push('Mentor');

    if ( $scope.me.IsReviewer == 'Yes' )
      user_types.push('Reviewer');

    if ( $scope.me.IsCandidate == 'Yes' )
      user_types.push('Admin');

    if ( $scope.me.IsCandidate == 'Yes' )
      user_types.push('Account Owner');

    $scope.user_type_string = user_types.join(', ');

    console.log($scope.me);
  });
});
