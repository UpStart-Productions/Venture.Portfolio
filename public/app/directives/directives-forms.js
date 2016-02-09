angular
  .module('app')

  .directive( 'fieldError', function( CONSTANTS )
  {
    return {
      restrict: 'AE',
      templateUrl: CONSTANTS.tplDir + 'tpl-form-field-error.html',
      replace: true,
      scope: {
        message: '@'
      }
    }
  });
