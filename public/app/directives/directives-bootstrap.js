// TODO: These are bootstrap directives.  Remove them if we can ever get
// module ui.bootstrap working.
function showtab() {
    return {
      link: function (scope, element, attrs) {
        element.click(function(e) {
            e.preventDefault();
            $(element).tab('show');
        });
      }
    };
};

function tooltip(){
  return {
    restrict: 'A',
    link: function(scope, element, attrs){
        $(element).hover(function(){
            // on mouseenter
            $(element).tooltip('show');
        }, function(){
            // on mouseleave
            $(element).tooltip('hide');
        });
    }
  };
};

app.directive("modalShow", function ($parse) {
    return {
        restrict: "A",
        link: function (scope, element, attrs) {

            //Hide or show the modal
            scope.showModal = function (visible, elem) {
              console.log(visible);
                if (!elem)
                    elem = element;

                if (visible)
                    $(elem).modal("show");
                else
                    $(elem).modal("hide");
            }

            //Watch for changes to the modal-visible attribute
            scope.$watch(attrs.modalShow, function (newValue, oldValue) {
              console.log(attrs.modalShow);
                scope.showModal(newValue, attrs.$$element);
            });

            //Update the visible value when the dialog is closed through UI actions (Ok, cancel, etc.)
            $(element).bind("hide.bs.modal", function () {
                $parse(attrs.modalShow).assign(scope, false);
                if (!scope.$$phase && !scope.$root.$$phase)
                    scope.$apply();
            });
        }

    };
});

angular
    .module('app')
    .directive('showtab', showtab)
    .directive('tooltip', tooltip)
