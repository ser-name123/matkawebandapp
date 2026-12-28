<div class="page-content">
	<div class="container-fluid">
		<div class="row row_col">
			<div class="col-sm-12 col-xl-6">
				<div class="card h100p">
					<div class="card-body">
						<h4 class="card-title">Add Bank Details</h4>
						<form class="theme-form mega-form" id="adminsettingFrm" name="adminsettingFrm" method="post">
							<input type="hidden" name="account_id" value="<?php if(isset($bank_id)){ echo $bank_id; }?>">
							<div class="form-group">
								<label class="col-form-label">Account Holder Name</label>
								<input class="form-control" type="text" name="ac_name" id="ac_name" value="<?php if(isset($ac_holder_name)){ echo $ac_holder_name;}?>" placeholder="Enter Account Holder Name">
							</div>
							<div class="form-group">
								<label class="col-form-label">Account Number</label>
								<input class="form-control" type="text" name="ac_number" id="ac_number" value="<?php if(isset($account_number)){ echo $account_number; }?>" placeholder="Enter Account Number">
							</div>
							<div class="form-group">
								<label class="col-form-label">IFSC Code</label>
								<input class="form-control" type="text" name="ifsc_code" id="ifsc_code"  value="<?php if(isset($ifsc_code)){ echo $ifsc_code; }?>" placeholder="Enter ">
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary waves-light m-t-10" id="submitBtn" name="buysubmitBtn">Submit</button>
							</div>
							<div class="form-group">
								<div id="error"></div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-xl-6">
				<div class="card h100p">
					<div class="card-body">
						<h4 class="card-title">Add App Link</h4>
						<form class="theme-form mega-form" id="appLinkFrm" name="appLinkFrm" method="post">
							<input type="hidden" name="id" value="<?php if(isset($app_link_id)){ echo $app_link_id; }?>">
							<div class="form-group">
								<label class="col-form-label">App Link</label>
								<input class="form-control" type="text" name="app_link" id="app_link" value="<?php if(isset($app_link)){ echo $app_link;}?>" placeholder="Enter APP Link">
							</div>
							<div class="form-group">
								<label class="col-form-label">Share Message</label>
								<textarea class="form-control" name="content" rows="4" id="content"><?php if(isset($content)){ echo $content;}?></textarea>
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary waves-light m-t-10" id="submitMobileBtn">Submit</button>
							</div>
							<div class="form-group">
								<div id="error_msg"></div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-xl-6">
				<div class="card h100p">
					<div class="card-body">
						<h4 class="card-title">Add UPI ID</h4>
						<form class="theme-form mega-form" id="adminUPIFrm" name="adminUPIFrm" method="post">
							<input type="hidden" name="account_id" value="<?php if(isset($bank_id)){ echo $bank_id; }?>">
							
							<?php
								$single_upi = '';
								if (!empty($google_upi_payment_id)) $single_upi = $google_upi_payment_id;
								elseif (!empty($upi_payment_id)) $single_upi = $upi_payment_id;
								elseif (!empty($phonepay_upi_payment_id)) $single_upi = $phonepay_upi_payment_id;
							?>
							<div class="row">
								<div class="form-group col-12">
									<label class="col-form-label">UPI Payment ID</label>
									<input class="form-control" type="text" name="upi_payment_id" id="upi_payment_id" value="<?php echo htmlspecialchars($single_upi); ?>" placeholder="Enter UPI ID (e.g. name@bank)">
								</div>
							</div>
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary waves-light m-t-10" id="upiSubmitBtn" name="upiSubmitBtn">Submit</button>
							</div>
							<div class="form-group">
								<div id="error_upi"></div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-xl-6">
				<div class="card h100p">
					<div class="card-body">
						<h4 class="card-title">App Maintainence</h4>
						<form class="theme-form mega-form" id="appMaintainenceFrm" name="appMaintainenceFrm" method="post">
							<input type="hidden" name="value_id" value="<?php if(isset($value_id)){ echo $value_id; }?>">
							<div class="form-group">
								<label class="col-form-label">Share Message</label>
								<textarea class="form-control" name="app_maintainence_msg" rows="4" id="app_maintainence_msg"><?php if(isset($app_maintainence_msg)){ echo $app_maintainence_msg;}?></textarea>
							</div>
							<div class="form-group col-6" style="margin-top:30px;">
								<div class="media">
									 <div class="custom-control custom-switch mb-3" dir="ltr">
										<input type="checkbox" class="custom-control-input" id="maintainence_msg_status" name="maintainence_msg_status" <?php if(isset($maintainence_msg_status) && $maintainence_msg_status==1){ echo 'checked'; } ?> value="1">
										<label class="custom-control-label" for="maintainence_msg_status">Show Msg (ON/OFF)</label>
									</div>
								</div>
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary waves-light m-t-10" id="submitBtnAppMaintainece" name="submitBtnAppMaintainece">Submit</button>
							</div>
							<div class="form-group">
								<div id="error_maintainence"></div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12 col-xl-12">
				<div class="row">
					<div class="col-sm-12 col-md-12 col-xl-12">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title">Add Value's</h4>
								<form class="theme-form mega-form" id="adminvaluesettingFrm" name="adminvaluesettingFrm" method="post">
									<input type="hidden" name="value_id" value="<?php if(isset($value_id)){ echo $value_id; }?>">
								<div class="row">
									<div class="form-group col-md-4">
										<label class="col-form-label">Minimum Deposite</label>
										<input class="form-control" type="number" min=0 name="min_deposite" id="min_deposite" value="<?php if(isset($min_deposite)){ echo $min_deposite;}?>" placeholder="Enter Min. Deposite Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Maximum Deposite</label>
										<input class="form-control" type="number" min=0 name="max_deposite" id="max_deposite" value="<?php if(isset($max_deposite)){ echo $max_deposite; }?>" placeholder="Enter Max Deposite Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Minimum Withdrawal</label>
										<input class="form-control" type="number" min=0 name="min_withdrawal" id="min_withdrawal"  value="<?php if(isset($min_withdrawal)){ echo $min_withdrawal; }?>" placeholder="Enter Min Withdrawal Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Maximum Withdrawal</label>
										<input class="form-control" type="number" min=0 name="max_withdrawal" id="max_withdrawal"  value="<?php if(isset($max_withdrawal)){ echo $max_withdrawal; }?>" placeholder="Enter Max Withdrawal Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Minimum Transfer</label>
										<input class="form-control" type="number" min=0 name="min_transfer" id="min_transfer"  value="<?php if(isset($min_transfer)){ echo $min_transfer; }?>" placeholder="Enter Min Transfer Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Maximum Transfer</label>
										<input class="form-control" type="number" min=0 name="max_transfer" id="max_transfer"  value="<?php if(isset($max_transfer)){ echo $max_transfer; }?>" placeholder="Enter Max Transfer Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Minimum Bid Amount</label>
										<input class="form-control" type="number" min=0 name="min_bid_amt" id="min_bid_amt"  value="<?php if(isset($min_bid_amt)){ echo $min_bid_amt; }?>" placeholder="Enter Min Bid Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Maximum Bid Amount</label>
										<input class="form-control" type="number" min=0 name="max_bid_amt" id="max_bid_amt"  value="<?php if(isset($max_bid_amt)){ echo $max_bid_amt; }?>" placeholder="Enter Max Bid Amount">
									</div>
									<div class="form-group col-md-4">
										<label class="col-form-label">Welcome Bonus</label>
										<input class="form-control" type="number" min=0 name="welcome_bonus" id="welcome_bonus"  value="<?php if(isset($welcome_bonus)){ echo $welcome_bonus; }?>" placeholder="Enter Welcome Bonus Amount">
									</div>
								</div>
								<div class="row">
									<div class="form-group col-2">
												<label  for="open_time">Withdraw Open Time</label>

												  <input name="withdraw_open_time" id="withdraw_open_time" class="form-control digits" value="<?php  echo $withdraw_open_time; ?>" type="time" >
												
									</div>
									<div class="form-group col-2">
												<label for="close_time">Withdraw Close Time</label>
												  <input name="withdraw_close_time" id="withdraw_close_time" class="form-control digits" type="time" value="<?php if(isset($withdraw_close_time)){ echo $withdraw_close_time; } ?>">
												
									</div>
									
									
									<div class="form-group col-2">
												<label  for="open_time">Withdraw Open Time Evening</label>

												  <input name="withdraw_open_time_evening" id="withdraw_open_time_evening" class="form-control digits" value="<?php  echo $withdraw_open_time_evening; ?>" type="time" >
												
									</div>
									<div class="form-group col-2">
												<label for="close_time">Withdraw Close Time Evening</label>
												  <input name="withdraw_close_time_evening" id="withdraw_close_time_evening" class="form-control digits" type="time" value="<?php if(isset($withdraw_close_time_evening)){ echo $withdraw_close_time_evening; } ?>">
												
									</div>
									
									<div class="form-group col-2" style="margin-top:30px;">
												
												<div class="media">
												
												 <div class="custom-control custom-switch mb-3" dir="ltr">
													<input type="checkbox" class="custom-control-input" id="global_batting_status" name="global_batting_status" <?php if(isset($global_batting_status) && $global_batting_status==1){ echo 'checked'; } ?> value="1">
													<label class="custom-control-label" for="global_batting_status">Global Batting</label>
												</div>
											
											  </div>
												
												
								   </div>
								   </div>
									<div class="form-group">
										<button type="submit" class="btn btn-primary waves-light m-t-10" id="submitValueBtn" name="submitValueBtn">Submit</button>
									</div>
									<div class="form-group">
										<div id="alert"></div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Main Settings Email OTP Verification Modal -->
<div class="modal fade" id="settingsOtpModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content" style="border-radius:12px;overflow:hidden;">
			<div class="modal-header" style="background:#081829;border-bottom:2px solid #D4AF37;">
				<h5 class="modal-title" style="color:#F5C542;font-weight:700;">Verify Email OTP to Save</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<p id="settingsOtpInfo" style="font-size:14px;color:#1E293B;margin-bottom:14px;">Enter the 6-digit OTP sent to your email.</p>
				<div class="form-group">
					<label style="font-weight:600;">6-Digit Email OTP</label>
					<input type="text" id="settings_otp_input" class="form-control text-center" maxlength="6" inputmode="numeric" placeholder="------" style="font-size:22px;letter-spacing:8px;font-weight:700;height:52px;" />
				</div>
				<div id="settingsOtpErr" style="color:#DC2626;font-size:13px;font-weight:600;margin-bottom:10px;display:none;"></div>
				<div class="d-flex justify-content-between align-items-center">
					<a href="javascript:void(0);" id="resendSettingsOtpBtn" style="color:#0D9488;font-weight:600;font-size:13px;">Resend OTP</a>
					<button type="button" class="btn btn-primary" id="confirmSettingsOtpBtn">Verify OTP &amp; Save</button>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
window.addEventListener('load', function () {
	if (typeof jQuery === 'undefined') return;
	var $ = jQuery;
	var baseUrl = $('#base_url').val() || '<?php echo base_url(); ?>';
	var pendingRequest = null;

	var formMap = {
		'#adminsettingFrm':      { url: 'add-admin-bank-detail', msgBox: '#error' },
		'#appLinkFrm':           { url: 'add-app-link',          msgBox: '#error_msg' },
		'#adminUPIFrm':          { url: 'add-admin-upi-detail',  msgBox: '#error_upi' },
		'#appMaintainenceFrm':   { url: 'add-app-maintainence',  msgBox: '#error_maintainence' },
		'#adminvaluesettingFrm': { url: 'add-admin-fix-values',  msgBox: '#alert' }
	};

	function sendSettingForm($form, cfg, otpCode, $triggerBtn) {
		var fd = new FormData($form[0]);
		if (otpCode) {
			fd.append('settings_otp', otpCode);
		}
		var origText = $triggerBtn ? $triggerBtn.html() : '';
		if ($triggerBtn) {
			$triggerBtn.prop('disabled', true).html(otpCode ? 'Verifying..' : 'Sending OTP..');
		}
		$('#settingsOtpErr').hide().text('');

		$.ajax({
			url: baseUrl + cfg.url,
			type: 'POST',
			data: fd,
			processData: false,
			contentType: false,
			dataType: 'json',
			success: function (data) {
				if ($triggerBtn) {
					$triggerBtn.prop('disabled', false).html(origText);
				}
				if (data.status === 'otp_required') {
					pendingRequest = { $form: $form, cfg: cfg };
					$('#settingsOtpInfo').text(data.msg);
					$('#settings_otp_input').val('');
					$('#settingsOtpErr').hide();
					$('#settingsOtpModal').modal('show');
					setTimeout(function () { $('#settings_otp_input').focus(); }, 300);
				} else if (data.status === 'otp_error') {
					$('#settingsOtpErr').text(data.msg).show();
				} else if (data.status === 'success') {
					pendingRequest = null;
					$('#settingsOtpModal').modal('hide');
					$(cfg.msgBox).html(data.msg).fadeIn('slow').delay(5000).fadeOut('slow');
				} else {
					$('#settingsOtpModal').modal('hide');
					$(cfg.msgBox).html(data.msg || '<div class="alert alert-danger">Update failed.</div>').fadeIn('slow').delay(5000).fadeOut('slow');
				}
			},
			error: function () {
				if ($triggerBtn) {
					$triggerBtn.prop('disabled', false).html(origText);
				}
				if (otpCode) {
					$('#settingsOtpErr').text('Network error. Please try again.').show();
				} else {
					$(cfg.msgBox).html('<div class="alert alert-danger">Request failed. Please try again.</div>').fadeIn('slow').delay(5000).fadeOut('slow');
				}
			}
		});
	}

	$.each(formMap, function (selector, cfg) {
		var $f = $(selector);
		if ($f.length) {
			$f.off('submit').on('submit', function (e) {
				e.preventDefault();
				e.stopImmediatePropagation();
				sendSettingForm($f, cfg, '', $f.find('button[type="submit"]'));
				return false;
			});
		}
	});

	$('#confirmSettingsOtpBtn').on('click', function () {
		if (!pendingRequest) return;
		var otp = $.trim($('#settings_otp_input').val());
		if (otp.length !== 6) {
			$('#settingsOtpErr').text('Please enter the 6-digit OTP.').show();
			return;
		}
		sendSettingForm(pendingRequest.$form, pendingRequest.cfg, otp, $(this));
	});

	$('#settings_otp_input').on('keypress', function (e) {
		if (e.which === 13) {
			e.preventDefault();
			$('#confirmSettingsOtpBtn').click();
		}
	});

	$('#resendSettingsOtpBtn').on('click', function () {
		if (!pendingRequest) return;
		var $btn = $(this);
		$btn.text('Sending..').css('pointer-events', 'none');
		sendSettingForm(pendingRequest.$form, pendingRequest.cfg, '', null);
		setTimeout(function () {
			$btn.text('Resend OTP').css('pointer-events', 'auto');
		}, 3000);
	});
});
</script>

