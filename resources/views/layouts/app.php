<!DOCTYPE html>
<html lang="en" ng-app="app">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/">

    <title>Venture ePortfolio</title>

    <!-- ***** FAVICONS *****-->
    <link rel="apple-touch-icon" sizes="57x57" href="/apple-touch-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/apple-touch-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-touch-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-touch-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-touch-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-touch-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-touch-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-touch-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon-180x180.png">
    <link rel="icon" type="image/png" href="/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="/android-chrome-192x192.png" sizes="192x192">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/png" href="/favicon-16x16.png" sizes="16x16">
    <link rel="manifest" href="/manifest.json">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="msapplication-TileImage" content="/mstile-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- ***** STYLESHEETS ***** -->
    <link href="/app/bower/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon fonts -->
    <link href="/app/font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="/app/css/animate.css" rel="stylesheet">
    <link href="/app/css/style.css" rel="stylesheet">
    <link href="/app/css/plugins/toastr/toastr.min.css" rel="stylesheet">
    <link href="/app/css/plugins/chosen/chosen.css" rel="stylesheet">
    <link href="/app/css/plugins/datepicker/angular-datepicker.min.css" rel="stylesheet">
    <link href="/app/css/plugins/awesome-bootstrap-checkbox/awesome-bootstrap-checkbox.css" rel="stylesheet">
    <link href="/app/css/plugins/textAngular/textAngular.css" rel="stylesheet">
    <link href="/app/css/plugins/ng-sortable/ng-sortable.css" rel="stylesheet">

    <!-- App specific styles -->
    <link href="/app/css/styles_app.css" rel="stylesheet">

    <!-- ***** JAVASCRIPT FILES ***** -->

    <script>
      <?php
      // Any data from server we need prior to making an AJAX call,
      // should go here
      ?>
      var site = {
        masquerade_secret_url: '<?=Config::get('site.masquerade_secret_url')?>',
        account_id: <?=App\Library\Me::get_account_id()?>,
        user_id: <?=App\Library\Me::get_id()?>,
        scoring_plugins: <?=json_encode(Config::get('site.scoring_plugins'))?>
      }
    </script>

    <!-- jQuery -->
      <script src="/app/bower/jquery/dist/jquery.min.js"></script>

    <!-- PDF.js -->
      <script src="/app/plugins/pdf/pdf.js"></script>

    <!-- Angular -->
      <script src="/app/bower/angular/angular.js"></script>
      <script src="/app/bower/angular-route/angular-route.min.js"></script>
      <script src="/app/bower/angular/angular-animate.min.js"></script>

    <!-- Plugins -->
      <!-- ng-file-upload -->
      <script src="/app/bower/ng-file-upload-shim/ng-file-upload-shim.min.js"></script>
      <script src="/app/bower/ng-file-upload/ng-file-upload.js"></script>

      <!-- Angular UI Bootstrap :: https://angular-ui.github.io/bootstrap -->
      <script src="/app/bower/bootstrap/dist/js/ui-bootstrap-tpls-1.1.2.min.js"></script>

      <!-- Template specific JS - looks like has something to do with page resizing on mobile -->
      <script src="/app/inspinia/inspinia.js"></script>

      <!-- Page load progress bar : optional (http://github.hubspot.com/pace/docs/welcome/) -->
      <script src="/app/plugins/pace/pace.min.js"></script>

      <!-- WYSIWYG Editor: textAnglar (https://github.com/fraywing/textAngular) -->
      <script src="/app/plugins/textAngular/textAngular-rangy.min.js"></script>
      <script src="/app/plugins/textAngular/textAngular-sanitize.min.js"></script>
      <script src="/app/plugins/textAngular/textAngular.min.js"></script>

      <!-- NG-Sortable for drag and drop reordering -->
      <script src="/app/plugins/ng-sortable/ng-sortable.min.js"></script>

      <!-- We all know who this is -->
      <script src="/app/bower/moment/min/moment.min.js"></script>
      <script src="/app/bower/moment-timezone/builds/moment-timezone.min.js"></script>

      <!-- Angular Toastr -->
      <script src="/app/plugins/toastr/toastr.min.js"></script>

    <!-- App config files -->
      <script src="/app/config/app.js"></script>
      <script src="/app/config/routes.js"></script>
      <script src="/app/config/text-angular.js"></script>

    <!-- Filters -->
      <script src="/app/filters/filters.js"></script>

    <!-- Directives -->
      <script src="/app/services/services.js"></script>

    <!-- Directives -->
      <script src="/app/directives/qtypes.js"></script>

      <!-- Inspinia directives TODO: migrate directives we're using to directives-app -->
      <script src="/app/directives/directives.js"></script>

      <!-- Our custom app directives -->
      <script src="/app/directives/directives-app.js"></script>

      <!-- Directives for forms -->
      <script src="/app/directives/directives-forms.js"></script>

      <!-- Moment -->
      <script src="/app/bower/angular-moment/angular-moment.min.js"></script>

    <!-- Helpers -->
      <script src="/app/helpers/helpers.js"></script>

    <!-- Controllers -->
      <script src="/app/controllers/users.js?v=1"></script>
      <script src="/app/controllers/user-profile.js?v=1"></script>
      <script src="/app/controllers/dashboard.js?v=1"></script>
      <script src="/app/controllers/common.js?v=1"></script>
      <script src="/app/controllers/modals.js?v=1"></script>
      <script src="/app/controllers/accounts.js?v=1"></script>
      <script src="/app/controllers/portfolio.js?v=1"></script>
      <script src="/app/controllers/portfolio-overview.js?v=1"></script>
      <script src="/app/controllers/portfolio-manager.js?v=1"></script>
      <script src="/app/controllers/portfolio-view.js?v=1"></script>
      <script src="/app/controllers/file-manager.js?v=1"></script>
      <script src="/app/controllers/messages.js?v=1"></script>
      <script src="/app/controllers/notifications.js?v=1"></script>
      <script src="/app/controllers/users-resume.js?v=1"></script>
      <script src="/app/controllers/users-select-assign.js?v=1"></script>
      <script src="/app/controllers/custom-questions.js?v=1"></script>
      <script src="/app/controllers/artifact.js?v=1"></script>
      <script src="/app/controllers/artifact-add-edit.js?v=1"></script>
      <script src="/app/controllers/scoring.js?v=1"></script>
      <script src="/app/controllers/help.js?v=1"></script>

    <!-- Custom jQuery stuff -->
      <script src="/app/jquery/app-jquery.js?v=1"></script>

  </head>

  <body class="top-navigation" ng-controller="SiteWideCtrl">
    <div id="skiptocontent" class="no-print">
      <a href="" ng-click="scrollTo('maincontent')" tabindex="1">Skip to main content</a>
    </div>

    <!-- Toastr notification container -->
    <toaster-container toaster-options="{
          'toaster-id': 'toaster-activity',
          'position-class': 'toast-bottom-left',
          'time-out': 2000,
          'showCloseButton': false
    }"></toaster-container>

    <div id="wrapper">
      <!-- Top navigation -->
      <div ng-include="'app/views/common/topnavbar.html'"></div>

      <!-- Page wrapper :: Main page content of all sorts goes here -->
      <div id="page-wrapper" class="gray-bg">
        <div class="">
          <a name="maincontent"></a>
          <!-- Where the wild things are -->
          <div ng-view></div>
        </div>

        <!-- Footer -->
        <div ng-include="'app/views/common/footer.html'"></div>
      </div>

    </div>
    <!-- End wrapper -->
  </body>

  <script type="text/javascript">
  $(document).ready(function() {
    // Init some stuff for DOM manipulation.
    app_jquery.init();
  });
  </script>

</html>
