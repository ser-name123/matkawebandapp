<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Krishna — Manual QR Payment</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            margin: 0; padding: 16px; min-height: 100vh;
            background: linear-gradient(160deg, #081829 0%, #0F2942 55%, #115E59 100%);
            color: #0F172A;
        }
        .pay-card {
            max-width: 440px; margin: 0 auto; background: #ffffff;
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 18px 40px rgba(0,0,0,0.35);
            border-top: 4px solid #D4AF37;
        }
        .pay-header {
            background: #081829; color: #F5C542; padding: 18px 20px; text-align: center;
        }
        .pay-header h2 { margin: 0; font-size: 20px; letter-spacing: 0.5px; }
        .pay-header .amt { font-size: 30px; font-weight: 800; color: #ffffff; margin: 6px 0 2px; }
        .pay-header .ord { font-size: 12px; color: #CBD5E1; }
        .pay-body { padding: 20px; }
        .qr-box {
            text-align: center; background: #F0F5FA; border: 2px dashed #0D9488;
            border-radius: 14px; padding: 16px; margin-bottom: 16px;
        }
        .qr-box img {
            max-width: 230px; width: 100%; height: auto; border-radius: 10px;
            background: #fff; padding: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .upi-row {
            display: flex; align-items: center; justify-content: space-between;
            background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px;
            padding: 10px 12px; margin-bottom: 16px;
        }
        .upi-id { font-weight: 700; color: #0F2942; font-size: 14px; word-break: break-all; }
        .btn-copy {
            background: #0F2942; color: #F5C542; border: none; border-radius: 8px;
            padding: 7px 12px; font-weight: 600; font-size: 12px; cursor: pointer; flex-shrink: 0;
        }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: #0F2942; }
        .form-control {
            width: 100%; padding: 11px 12px; border: 1.5px solid #CBD5E1;
            border-radius: 10px; font-size: 15px; outline: none;
        }
        .form-control:focus { border-color: #0D9488; }
        .btn-submit {
            width: 100%; padding: 13px; border: none; border-radius: 10px;
            background: linear-gradient(135deg, #0F2942 0%, #0D9488 100%);
            color: #ffffff; font-size: 16px; font-weight: 700; cursor: pointer;
        }
        .btn-submit:disabled { opacity: 0.6; }
        .alert { padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 14px; font-weight: 600; }
        .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
        .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
        .steps { font-size: 12px; color: #475569; margin: 0 0 14px; padding-left: 18px; }
        .steps li { margin-bottom: 4px; }
    </style>
</head>
<body>
<div class="pay-card">
    <div class="pay-header">
        <h2>KRISHNA QR PAYMENT</h2>
        <div class="amt">₹ <?php echo number_format((float)$fund->request_amount, 0); ?></div>
        <div class="ord">Order ID: <?php echo htmlspecialchars($fund->request_number); ?></div>
    </div>

    <div class="pay-body">
        <?php if (!empty($fund->client_txn_id) && (int)$fund->request_status === 0) { ?>
            <div class="alert alert-success">
                Payment details already submitted (UTR: <?php echo htmlspecialchars($fund->client_txn_id); ?>). Waiting for Admin approval.
            </div>
        <?php } ?>

        <div class="qr-box">
            <?php if (!empty($qr_image_url)) { ?>
                <img src="<?php echo htmlspecialchars($qr_image_url); ?>" alt="Scan QR to Pay">
                <div style="margin-top:8px; font-size:12px; color:#0F2942; font-weight:600;">Scan this QR Code with PhonePe / GPay / Paytm</div>
            <?php } elseif (!empty($upi_id)) {
                $upi_uri = 'upi://pay?pa=' . urlencode($upi_id) . '&pn=' . urlencode($holder_name) . '&am=' . urlencode($fund->request_amount) . '&cu=INR&tn=' . urlencode($fund->request_number);
                $auto_qr = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . urlencode($upi_uri);
            ?>
                <img src="<?php echo $auto_qr; ?>" alt="Scan UPI QR">
                <div style="margin-top:8px; font-size:12px; color:#0F2942; font-weight:600;">Scan UPI QR to Pay ₹<?php echo number_format((float)$fund->request_amount, 0); ?></div>
            <?php } else { ?>
                <p style="color:#991B1B; font-weight:600; margin:10px 0;">QR Code not uploaded by Admin yet. Please contact support.</p>
            <?php } ?>
        </div>

        <?php if (!empty($upi_id)) { ?>
        <div class="upi-row">
            <div>
                <div style="font-size:11px; color:#64748B;">UPI ID (<?php echo htmlspecialchars($holder_name); ?>)</div>
                <div class="upi-id" id="upiText"><?php echo htmlspecialchars($upi_id); ?></div>
            </div>
            <button type="button" class="btn-copy" onclick="copyUpi()">Copy UPI</button>
        </div>
        <?php } ?>

        <ol class="steps">
            <li>Scan the QR code above (or copy UPI ID) and pay exactly <strong>₹<?php echo number_format((float)$fund->request_amount, 0); ?></strong>.</li>
            <li>Enter your <strong>12-digit UTR / Transaction ID</strong> below and attach screenshot (optional).</li>
            <li>Admin will verify and credit the amount to your Krishna wallet.</li>
        </ol>

        <div id="msgBox"></div>

        <form id="manualUtrForm" enctype="multipart/form-data">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($fund->request_number); ?>">
            <div class="form-group">
                <label>UTR / Transaction Reference Number *</label>
                <input type="text" name="utr_number" id="utr_number" class="form-control" required minlength="6"
                       value="<?php echo htmlspecialchars((string)$fund->client_txn_id); ?>"
                       placeholder="Enter 12-digit UTR / Ref No.">
            </div>
            <div class="form-group">
                <label>Payment Screenshot (Optional)</label>
                <input type="file" name="receipt" accept="image/*" class="form-control" style="padding:8px;">
            </div>
            <button type="submit" id="submitBtn" class="btn-submit">I Have Paid — Submit Request</button>
        </form>
    </div>
</div>

<script>
function copyUpi() {
    var txt = document.getElementById('upiText').innerText;
    if (navigator.clipboard) {
        navigator.clipboard.writeText(txt);
    }
    var btn = document.querySelector('.btn-copy');
    btn.innerText = 'Copied!';
    setTimeout(function(){ btn.innerText = 'Copy UPI'; }, 1500);
}

document.getElementById('manualUtrForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('submitBtn');
    var msgBox = document.getElementById('msgBox');
    btn.disabled = true;
    btn.innerText = 'Submitting...';

    var fd = new FormData(this);
    fetch('<?php echo base_url("payment/submit-manual-utr"); ?>', {
        method: 'POST',
        body: fd
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
        if (res.status) {
            msgBox.innerHTML = '<div class="alert alert-success">' + res.msg + '<br><small>Redirecting back to wallet...</small></div>';
            btn.innerText = 'Submitted ✓ Redirecting...';
            setTimeout(function() {
                window.location.href = 'winnermatka://payment-success';
            }, 1300);
        } else {
            msgBox.innerHTML = '<div class="alert alert-error">' + res.msg + '</div>';
            btn.disabled = false;
            btn.innerText = 'I Have Paid — Submit Request';
        }
    })
    .catch(function() {
        msgBox.innerHTML = '<div class="alert alert-error">Network error. Please try again.</div>';
        btn.disabled = false;
        btn.innerText = 'I Have Paid — Submit Request';
    });
});
</script>
</body>
</html>
