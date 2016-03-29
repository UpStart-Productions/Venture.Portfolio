<div class="loginColumns animated fadeInDown" ng-controller="AuthLoginCtrl">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="ibox-content">
                <form class="m-t" ng-submit="login_submit()">

                    <p ng-show="error_msg" style="color: red;">Wrong email or password. Please try again.</p>

                    <div class="form-group">
                      <input type="text" class="form-control" placeholder="Email" ng-model="fields.UsersEmail" />
                    </div>

                    <div class="form-group">
                      <input type="password" class="form-control" placeholder="Password" ng-model="fields.UsersPassword" />
                    </div>

                    <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

                    <a href="/forget_password">
                        <small>Forgot password?</small>
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
