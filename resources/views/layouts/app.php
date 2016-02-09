<!DOCTYPE html>
<html lang="en" ng-app="app">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/">
    
    <title>NICE ePortfolio</title>
    
    <!-- ***** STYLESHEETS ***** -->
    <link href="/app/bower/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/app/font-awesome/css/font-awesome.css" rel="stylesheet">
    
    <link href="/app/css/animate.css" rel="stylesheet">
    <link href="/app/css/style.css" rel="stylesheet">
    <link href="/app/css/plugins/chosen/chosen.css" rel="stylesheet">
    <link href="/app/css/plugins/dropzone/dropzone.css" rel="stylesheet">
    <link href="/app/css/plugins/datepicker/angular-datepicker.min.css" rel="stylesheet">
    <link href="/app/css/plugins/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css" rel="stylesheet">
    
    <!-- App specific styles -->
    <link href="/app/css/styles_app.css" rel="stylesheet">
    
    <!-- ***** JAVASCRIPT FILES ***** -->
    
    <script>
      var site = {
        account_id: <?=Auth::user()->AccountsId?>
      }
    </script>

    <!-- Angular -->
    <script src="/app/bower/angular/angular.js"></script>
    <script src="/app/bower/angular-route/angular-route.min.js"></script>
    
    <!-- jQuery -->
    <script src="app/bower/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap -->
    <script src="app/bower/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="app/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="app/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- TODO: I have no idea how to get this to work.  Check it out again. -->
    <!--<script src="app/bower/bootstrap/dist/js/ui-bootstrap-tpls-1.1.2.min.js"></script>-->
    <!-- Trying custom Angular UI Bootstrap stuff -->
    <!--
    <script src="app/bower/bootstrap/dist/js/ui-bootstrap-custom-1.1.2.min.js"></script>
    <script src="app/bower/bootstrap/dist/js/ui-bootstrap-custom-tpls-1.1.2.min.js"></script>
    -->

    <script src="app/inspinia/inspinia.js"></script>
    <script src="app/plugins/pace/pace.min.js"></script>
    <script src="app/plugins/dropzone/dropzone_new.js"></script>
    <script src="app/plugins/datepicker/angular-datepicker.js"></script>
    <script src="app/plugins/moment/moment.min.js"></script>
    
    <!-- App bootstrap and routes -->
    <script src="/app/config/app.js"></script> 
    <script src="/app/config/routes.js"></script> 
    
    <!-- Filters -->
    <script src="/app/filters/dateToISO.js"></script>

    <!-- Directives -->
    <script src="/app/directives/directives.js"></script>
    <script src="/app/directives/directives-bootstrap.js"></script>
    <script src="/app/directives/directives-forms.js"></script>
    
    <!-- Controllers -->
    <script src="/app/controllers/users.js"></script>    
    <script src="/app/controllers/users-manager.js"></script>
    <script src="/app/controllers/user-profile.js"></script>
    <script src="/app/controllers/dashboard.js"></script>
    <script src="/app/controllers/common.js"></script>  
    <script src="/app/controllers/accounts.js"></script>
    <script src="/app/controllers/portfolio.js"></script>
    <script src="/app/controllers/portfolio-overview.js"></script>
    <script src="/app/controllers/portfolio-manager.js"></script>

  </head>

  <body ng-controller="SiteWideCtrl">
    <div id="wrapper">
      <!-- Left-hand navigation -->
      <div ng-include="'app/views/common/leftnavcolumn.html'"></div>
      
      <!-- Page wrapper :: Main page content of all sorts goes here -->
      <div id="page-wrapper" class="gray-bg">
        <!-- Top nav-bar -->
        <div ng-include="'app/views/common/topnavbar.html'"></div>
        
        <!-- Where the wild things are -->
        <div ng-view></div> 
        
        <!-- Footer -->
        <div ng-include="'app/views/common/footer.html'"></div>  
      </div>
      
    </div>
    <!-- End wrapper -->

    <!-- Modal windows -->
    <!--<div ng-include="'app/views/common/modals/modal-delete.html'"></div>  -->
    <!-- End Modal windows -->
  </body>
</html>
