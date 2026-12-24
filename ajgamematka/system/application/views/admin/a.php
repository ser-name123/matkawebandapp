<div class="home-btn d-none d-sm-block">
  <a href="
		<?php echo base_url(); ?>" class="text-dark">
    <i class="mdi mdi-home-variant h2"></i>
  </a>
</div>
<div class="account-pages my-5 pt-sm-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-2"></div>
      <div class="col-md-8" style="background: #fff;padding: 0px;margin: 0px;border-radius:10px;">
        <div class="row" style="display:flex;justify-content: space-between;border-radius: 12px;align-items: center;max-width: 758px;margin: 0px auto;padding: 0px;">
        <div class="col-md-4 col-sm-12 col-xs-12" style="background: #fff;
    padding: 12px;">
            <form method="post" class="theme-form" id="loginform" style="width:300px;">
              <h4>KRISHNA ADMIN LOGIN</h4>
              <div class="form-group">
                <label class="col-form-label pt-0">User Name</label>
                <input  style="padding:24px;" class="form-control" type="text" id="name" name="name" placeholder="Enter Username" data-original-title="" title="">
              </div>
              <div class="form-group">
                <label class="col-form-label pt-0">Password</label>
                <input style="padding:24px;" class="form-control" type="password" id="password" name="password" placeholder="Enter Password" data-original-title="" title="">
              </div>
              <div class="form-group mt-3 mb-0">
                <button class="btn btn-primary btn-block" id="submitBtn" type="submit" data-original-title="" title="">LOGIN</button>
              </div>
              <div class="mt-2">
                <div id="loginmsg"></div>
              </div>
            </form>
          </div>
          <div class="col-md-4 col-sm-12 col-xs-12" style="background: #000;height: 32vh;align-items: center;display: flex;justify-content: center;border-radius:10px;">
              <img alt="Krishna Logo" class="center img-fluid" style="max-height:160px; width:auto;" src="<?php echo base_url(); ?>assets/img/logo-2.png?v=2" data-original-title="" title="Krishna">
          </div>
        </div>
      </div>
      <div class="col-md-2"></div>
    </div>
  </div>
</div>