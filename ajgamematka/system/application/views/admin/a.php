<style>
  body {
    background: linear-gradient(145deg, #07121E 0%, #0F2942 55%, #091828 100%) !important;
    min-height: 100vh;
    margin: 0;
  }
  .km-login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 16px;
  }
  .km-login-card {
    width: 100%;
    max-width: 820px;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
    display: flex;
    flex-direction: row;
  }
  .km-login-brand {
    flex: 0 0 42%;
    background: radial-gradient(circle at top, #132C47 0%, #07111C 100%);
    padding: 40px 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-right: 1px solid rgba(212, 175, 55, 0.22);
  }
  .km-login-brand img {
    width: 136px;
    height: 136px;
    object-fit: contain;
    border-radius: 50%;
    filter: drop-shadow(0 8px 20px rgba(212, 175, 55, 0.25));
  }
  .km-login-brand h3 {
    color: #D4AF37;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin: 18px 0 4px;
  }
  .km-login-brand p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 13px;
    margin: 0;
  }
  .km-login-form-box {
    flex: 1;
    padding: 40px 34px;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .km-login-form-box h4 {
    color: #0F2942;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 6px;
  }
  .km-login-subtitle {
    color: #64748B;
    font-size: 13px;
    margin-bottom: 24px;
  }
  .km-login-form-box .form-group {
    margin-bottom: 18px;
  }
  .km-login-form-box label {
    font-weight: 600;
    font-size: 13px;
    color: #1E293B;
    margin-bottom: 6px;
    display: block;
  }
  .km-login-form-box .form-control {
    width: 100% !important;
    height: 48px !important;
    padding: 10px 14px !important;
    border-radius: 10px !important;
    border: 1.5px solid #CBD5E1 !important;
    font-size: 15px !important;
    color: #0F172A !important;
    background: #F8FAFC !important;
    box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
  }
  .km-login-form-box .form-control:focus {
    border-color: #0F2942 !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(15, 41, 66, 0.12) !important;
    outline: none;
  }
  .km-login-btn {
    width: 100%;
    height: 48px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #0F2942 0%, #163B5E 100%) !important;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 15px;
    letter-spacing: 0.6px;
    box-shadow: 0 6px 16px rgba(15, 41, 66, 0.28);
    transition: transform 0.15s, opacity 0.2s;
  }
  .km-login-btn:active {
    transform: scale(0.99);
  }
  #admin_otp {
    height: 54px !important;
    font-size: 22px !important;
    letter-spacing: 8px;
    text-align: center;
    font-weight: 700;
  }
  @media (max-width: 767px) {
    .km-login-wrapper {
      align-items: flex-start;
      padding: 24px 14px 20px;
    }
    .km-login-card {
      flex-direction: column;
      max-width: 420px;
      border-radius: 16px;
    }
    .km-login-brand {
      flex: none;
      padding: 26px 20px 22px;
      border-right: none;
      border-bottom: 2px solid rgba(212, 175, 55, 0.35);
    }
    .km-login-brand img {
      width: 96px;
      height: 96px;
    }
    .km-login-brand h3 {
      font-size: 18px;
      margin-top: 12px;
    }
    .km-login-form-box {
      padding: 26px 20px 28px;
    }
    .km-login-form-box h4 {
      font-size: 19px;
      text-align: center;
    }
    .km-login-subtitle {
      text-align: center;
      margin-bottom: 20px;
    }
  }
</style>

<div class="home-btn d-none d-md-block">
  <a href="<?php echo base_url(); ?>" style="color:#D4AF37;">
    <i class="mdi mdi-home-variant h2"></i>
  </a>
</div>

<div class="km-login-wrapper">
  <div class="km-login-card">
    <div class="km-login-brand">
      <img alt="Krishna Logo" src="<?php echo base_url(); ?>assets/img/logo-2.png?v=2" title="Krishna">
      <h3>KRISHNA ADMIN</h3>
      <p>Secure Management Panel</p>
    </div>

    <div class="km-login-form-box">
      <form method="post" class="theme-form" id="loginform" style="width:100%;">
        <h4>Admin Sign In</h4>
        <p class="km-login-subtitle">Verify with Email OTP to access dashboard</p>

        <div id="credentialsSection">
          <div class="form-group">
            <label for="name">User Name</label>
            <input class="form-control" type="text" id="name" name="name" placeholder="Enter Username" autocomplete="username">
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input class="form-control" type="password" id="password" name="password" placeholder="Enter Password" autocomplete="current-password">
          </div>
          <div class="form-group mt-3 mb-0">
            <button class="btn btn-primary btn-block km-login-btn" id="submitBtn" type="submit">SEND OTP</button>
          </div>
        </div>

        <div id="otpSection" style="display:none;">
          <p style="font-size:13px;color:#0F2942;margin-bottom:14px;background:#F1F5F9;padding:10px 12px;border-radius:8px;" id="otpInfoText">Enter the 6-digit OTP sent to your email.</p>
          <div class="form-group">
            <label for="admin_otp">Email OTP</label>
            <input class="form-control" type="text" id="admin_otp" name="otp" maxlength="6" inputmode="numeric" placeholder="------" autocomplete="one-time-code">
          </div>
          <div class="form-group mt-3 mb-0">
            <button class="btn btn-primary btn-block km-login-btn" id="verifyOtpBtn" type="button">VERIFY OTP &amp; LOGIN</button>
          </div>
          <div class="d-flex justify-content-between mt-3" style="font-size:13px;">
            <a href="javascript:void(0);" id="resendOtpBtn" style="color:#0D9488;font-weight:600;">Resend OTP</a>
            <a href="javascript:void(0);" id="backToLoginBtn" style="color:#64748B;">Back</a>
          </div>
        </div>

        <div class="mt-3">
          <div id="loginmsg"></div>
        </div>
      </form>
    </div>
  </div>
</div>