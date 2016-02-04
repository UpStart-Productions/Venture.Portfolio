<div class="loginColumns animated fadeInDown" ng-controller="AuthLoginCtrl">
    <div class="row">

        <div class="col-md-6">
            <h2 class="font-bold">Welcome to porfolio.nationaldb.org</h2>

            <p>
              Some sort of text should go here?
            </p>


        </div>
        <div class="col-md-6">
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

                    <a href="#">
                        <small>Forgot password?</small>
                    </a>

                    <p class="text-muted text-center">
                        <small>Do not have an account?</small>
                    </p>
                    
                    <a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>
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