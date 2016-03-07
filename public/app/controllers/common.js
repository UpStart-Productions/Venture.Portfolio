//
// common.js - controllers used throughout the site
//

//
// ModalDeleteCtrl - Controller for delete modal window
//
app.controller('ModalDeleteCtrl', function ( $scope, $uibModal, $log )
{  
  // TODO: Figure out what kind of modal/template/Ctrl we need to
  // accommodate DELETE and REMOVE.  Modal titles, messages, button labels
  // are all going to be different.

  // Delete
  $scope.delete = function () 
  {
    $rootScope.$emit('delete_' + item_obj.item_type, { Id: item_obj.item_id }); 
    $uibModalInstance.close();    
  }
  
  // Open
  $scope.open = function ( item_type, item_id, action ) {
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
app.controller('ModalUserSelectCtrl', function ( $scope, $uibModal, $http )
{
  $scope.open = function ( user_type, ptype_id, title ) {
    // user_type = all, candidates, mentors, reviewers, admins
    // attach_to = ptype, candidate

    // Get users of user_type
    $http.get('/api/v1/users/type/' + user_type + '?account_id=' + site.account_id).success(function (json) {
      $scope.users = json.data;

      $scope.item_obj = {
        user_type: user_type,
        ptype_id: ptype_id,
        title: title,
        users: $scope.users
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
    });
  };

});

//
// ModalUserSelectCtrl - Controller for displaying user search/select modal.
//
app.controller('ModalUserAssignCtrl', function ( $scope, $uibModal, $http )
{
  $scope.open = function ( user_id, user_type, ptype_id ) {
    // Get candidates (portfolios) for this portfolio type.
    $http.get( '/api/v1/ptypes/get_candidates_for_ptype/' + ptype_id + '?account_id=' + site.account_id ).success(function (json) {
      $scope.users = json.data;

      $scope.item_obj = {
        user_id: user_id,
        title: user_type,
        users: $scope.users,
        user_type: user_type
      }

      var modalInstance = $uibModal.open({
        animation: true,
        templateUrl: '/app/views/common/modals/modal-user-assign.html',
        controller: 'ModalInstanceCtrl',
        size: 'lg',
        resolve: {
          item_obj: function () {
            return $scope.item_obj;
          }
        }
      });
    });
  };
});

//
// ModalInstanceCtrl - General Modal Controller
//
app.controller('ModalInstanceCtrl', function ($scope, $rootScope, $uibModalInstance, item_obj) {
  // For deleting and removing
  $scope.item_type = item_obj.item_type;
  $scope.action = item_obj.action;

  // For users selection
  $scope.users = item_obj.users;
  $scope.user_type = item_obj.user_type;
  $scope.ptype_id = item_obj.ptype_id;
  $scope.user_id = item_obj.user_id;

  // Modal title
  $scope.modal_title = item_obj.title;

  $scope.cancel = function () {
    $uibModalInstance.dismiss('cancel');
  };

  // Close modal from another controller.
  $rootScope.$on('close_modal', function (event, args) {
    $uibModalInstance.close();
  });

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
});

//
// DatepickerCtrl - Controller for datepicker popups
//
app.controller('DatepickerCtrl', function ($scope) {
  $scope.clear = function() {
    $scope.dt = null;
  };

  $scope.datePickerIsOpen = false;

  $scope.datePickerOpen = function( $event )
  {
    $scope.datePickerIsOpen = true;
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
  });
});

app.controller('PDFCtrl', function($scope, pdfDelegate, $timeout) {
  $scope.render_pdf = function( pdfURL, index )
  {
    //pdfDelegate.$getByHandle('pdf-container-1').load( '/app/PSOTrainingSchedule.pdf' );
    pdfDelegate.$getByHandle('pdf-container-2').load( 'http://5c2cabd466efc6790a0a-6728e7c952118b70f16620a9fc754159.r37.cf1.rackcdn.com/cms/PSO_Training_Schedule_3247.pdf' );
  }

    /*
    console.log(pdfURL);
    $scope.pdfName = 'Relativity: The Special and General Theory by Albert Einstein';
    $scope.pdfUrl = pdfURL;
    $scope.scroll = 0;
    $scope.loading = 'loading';

    $scope.getNavStyle = function(scroll) {
      if(scroll > 100) return 'pdf-controls fixed';
      else return 'pdf-controls';
    }

    $scope.onError = function(error) {
      //console.log(error);
    }

    $scope.onLoad = function() {
      $scope.loading = '';
    }

    $scope.onProgress = function(progress) {
      //console.log(progress);
    }
    */
});
