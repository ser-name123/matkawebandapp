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
            max-width: 430px;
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
        .agent-login-header img {
            height: 78px;
            width: 78px;
            object-fit: contain;
        }
        .agent-login-header h4 {
            color: #F5C542;
            font-weight: 700;
            margin-top: 12px;
            margin-bottom: 4px;
            letter-spacing: 0.6px;
        }
        .agent-login-header p {
            color: #CBD5E1;
            font-size: 13px;
            margin: 0;
        }
        .agent-login-body { padding: 28px 28px 24px; }
        .btn-krishna {
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
        }
        .btn-krishna:hover {
            background: linear-gradient(135deg, #081829 0%, #0F766E 100%);
            color: #F5C542;
        }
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
                    <label class="font-weight-bold">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-krishna btn-block mt-3">Sign In to Agent Panel</button>
            </form>
            <div class="text-center mt-3">
                <a href="<?php echo base_url(); ?>" style="color:#0D9488; font-size:13px;">&larr; Back to Krishna Website</a>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('adminassets/libs/jquery/jquery.min.js'); ?>"></script>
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
    </script>
</body>
</html>
