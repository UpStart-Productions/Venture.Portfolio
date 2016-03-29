<div class="loginColumns animated fadeInDown" ng-controller="AuthForgotPasswordCtrl">
    <div class="row">

        <div class="col-md-6">
            <h2 class="font-bold">Welcome to porfolio.nationaldb.org</h2>

            <p>
              Some sort of text should go here?
            </p>


        </div>
        <div class="col-md-6">
            <div class="ibox-content">
                <form class="m-t" ng-submit="reset_submit()">

                    <p ng-show="error_msg" style="color: red;">Wrong email. Please try again.</p>

                    <p ng-show="success_msg" style="color: green;">Please check your email. We sent you instructions.</p>

                    <div class="form-group">
                      <input type="text" class="form-control" placeholder="Email" ng-model="fields.UsersEmail" />
                    </div>

                    <button type="submit" class="btn btn-primary block full-width m-b">Reset Password</button>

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
