<script>
  var hash = '<?=$hash?>';
</script>

<div class="loginColumns animated fadeInDown" ng-controller="AuthSetPasswordCtrl">
    <div class="row">

        <div class="col-md-6">
            <h2 class="font-bold">Welcome to porfolio.nationaldb.org</h2>

            <p>
              Please set a password.
            </p>


        </div>
        <div class="col-md-6">
            <div class="ibox-content">
                <form class="m-t" ng-submit="submit()">

                    <p ng-show="error_msg" style="color: red;">{{ error_msg }}</p>

                    <div class="form-group">
                      <input type="password" class="form-control" placeholder="Password" ng-model="fields.UsersPassword" />
                    </div>

                    <button type="submit" class="btn btn-primary block full-width m-b">Set Password</button>
                </form>
            </div>
        </div>
    </div>
    <hr/>
    <div class="row">
        <div class="col-md-6">
            porfolio.nationaldb.org | A NCDB Project
        </div>
        <div class="col-md-6 text-right">
           <small>© 2016</small>
        </div>
    </div>
</div>