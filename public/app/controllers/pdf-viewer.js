/* angular */
(function (angular) {
    'use strict';
    angular.module('pdfviewer', [
        'angular-pdfjs'
    ])
    .controller('pdfCtrl', function ($scope) {
      var url_array = window.location.href.split('?');
      $scope.pdfUrl = url_array[1];
    });
}(angular));
