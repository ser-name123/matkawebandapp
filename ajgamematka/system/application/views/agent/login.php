<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishna Agent Panel - Login</title>
    <link rel="shortcut icon" href="<?php echo base_url('adminassets/images/brand-logo-2.png?v=2'); ?>">
    <link href="<?php echo base_url('adminassets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #081829 0%, #0F2942 55%, #115E59 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .agent-login-card {
            max-width: 440px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            border-top: 4px solid #D4AF37;
        }
        .agent-login-header {
            background: #081829;
            padding: 28px 24px 20px;
            text-align: center;
        }
        .agent-login-header img { height: 78px; width: 78px; object-fit: contain; }
        .agent-login-header h4 { color: #F5C542; font-weight: 700; margin-top: 12px; margin-bottom: 4px; letter-spacing: 0.6px; }
        .agent-login-header p { color: #CBD5E1; font-size: 13px; margin: 0; }
        .agent-login-body { padding: 28px 28px 24px; }
        .btn-krishna {
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
        }
        .btn-krishna:hover { background: linear-gradient(135deg, #081829 0%, #0F766E 100%); color: #F5C542; }
    </style>
</head>
<body>
    <div class="agent-login-card">
        <div class="agent-login-header">
            <img src="<?php echo base_url('adminassets/images/brand-logo-2.png?v=2'); ?>" alt="Krishna">
            <h4>KRISHNA AGENT PANEL</h4>
            <p>Sign in with your Agent credentials</p>
        </div>
        <div class="agent-login-body">
            <div id="agentLoginMsg"></div>
            <form id="agentLoginForm">
                <div class="form-group">
                    <label class="font-weight-bold">Username / Email / Phone</label>
                    <input type="text" name="username" class="form-control" required placeholder="Enter username, email or phone">
                </div>
                <div class="form-group">
                    <div class="d-flex justify-content-between">
                        <label class="font-weight-bold">Password</label>
                        <a href="#" data-toggle="modal" data-target="#forgotPassModal" style="color:#0D9488; font-size:13px; font-weight:600;">Forgot Password?</a>
                    </div>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-krishna btn-block mt-3">Sign In to Agent Panel</button>
            </form>
            <div class="text-center mt-3">
                <a href="<?php echo base_url(); ?>" style="color:#0D9488; font-size:13px;">&larr; Back to Krishna Website</a>
            </div>
        </div>
    </div>

    <!-- Forgot / Reset Password Modal -->
    <div class="modal fade" id="forgotPassModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius:14px; overflow:hidden;">
                <div class="modal-header" style="background:#081829; color:#F5C542;">
                    <h5 class="modal-title font-weight-bold">Reset Agent Password</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form id="forgotPassForm">
                    <div class="modal-body">
                        <div id="forgotPassMsg"></div>
                        <p class="text-muted small">Verify your Agent Username (or Email) and registered Phone Number to set a new password.</p>
                        <div class="form-group">
                            <label class="font-weight-bold">Agent Username or Email *</label>
                            <input type="text" name="identifier" class="form-control" required placeholder="e.g. krishna_agent">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Registered Phone Number *</label>
                            <input type="text" name="phone" class="form-control" required placeholder="10-digit registered phone">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">New Password *</label>
                            <input type="password" name="new_password" class="form-control" required minlength="4" placeholder="Enter new password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-krishna px-4">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('adminassets/libs/jquery/jquery.min.js'); ?>"></script>
    <script src="<?php echo base_url('adminassets/libs/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script>
        $('#agentLoginForm').on('submit', function (e) {
            e.preventDefault();
            $.post('<?php echo base_url("agent/login-check"); ?>', $(this).serialize(), function (res) {
                if (res.status === 'success') {
                    $('#agentLoginMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
                    setTimeout(function () { window.location.href = '<?php echo base_url("agent/dashboard"); ?>'; }, 500);
                } else {
                    $('#agentLoginMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
                }
            }, 'json');
        });

        $('#forgotPassForm').on('submit', function (e) {
            e.preventDefault();
            $.post('<?php echo base_url("agent/forgot-password"); ?>', $(this).serialize(), function (res) {
                if (res.status === 'success') {
                    $('#forgotPassMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
                    setTimeout(function () { $('#forgotPassModal').modal('hide'); $('#forgotPassForm')[0].reset(); }, 1200);
                } else {
                    $('#forgotPassMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
                }
            }, 'json');
        });
    </script>
</body>
</html>
