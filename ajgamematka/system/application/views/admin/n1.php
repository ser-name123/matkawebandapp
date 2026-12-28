<div class="page-content">
	<div class="container-fluid">

		<div class="row">

			<div class="col-sm-6 col-md-6 mr-auto ml-auto">

				<div class="card">

				  <div class="card-body">

				  <h4 class="card-title"><?php if(isset($banner_title2)) echo $banner_title2;?></h4>

				  <?php if ($this->session->flashdata('fcm_upload_success')): ?>
					<div class="alert alert-success"><?php echo $this->session->flashdata('fcm_upload_success'); ?></div>
				  <?php endif; ?>
				  <?php if ($this->session->flashdata('fcm_upload_error')): ?>
					<div class="alert alert-danger"><?php echo $this->session->flashdata('fcm_upload_error'); ?></div>
				  <?php endif; ?>

				  <?php if (empty($fcm_configured)): ?>
					<div class="alert alert-warning" style="border-left:4px solid #f59e0b;">
						<strong>One-Time Setup Required:</strong> Upload <code>firebase-service-account.json</code> to enable live Push Notifications.
						<form action="<?php echo base_url('upload-firebase-key'); ?>" method="post" enctype="multipart/form-data" class="mt-2 d-flex align-items-center" style="gap:8px;">
							<input type="file" name="firebase_json" accept=".json,application/json" class="form-control-file" required />
							<button type="submit" class="btn btn-sm btn-warning">Upload Key</button>
						</form>
					</div>
				  <?php else: ?>
					<div class="mb-3">
						<span class="badge badge-success" style="font-size:12px;padding:6px 10px;">Firebase Push Connected &#10003;</span>
					</div>
				  <?php endif; ?>

				<form id="sendNotificationFrm" name="sendNotificationFrm" method="post" >


				<div class="">
			

						<div class="form-group">

						<label for="exampleInputEmail1">User List</label>

						<select name="user_id" id="user_id" class="form-control select2">
							<option value="">Select Users</option>
							<option value="all">All</option>
							<?php if(isset($user_result)){ foreach($user_result as $rs){?>
							
							<option value="<?php echo $rs->user_id;?>"><?php echo $rs->user_name.' ('.$rs->mobile.')';?></option>
							
							<?php } }?>
						</select>

					</div>	

					
					<div class="form-group">

						<label for="exampleInputEmail1">Notice Title</label>

						<input type="text" name="notice_title" id="notice_title" class="form-control" placeholder="Enter Title"/>

					</div>	
			

					<div class="form-group">

						<label>Notification Content</label>

						<textarea class="form-control" name="notification_content" rows="5" id="notification_content"></textarea>

					</div>
		

					<div class="form-group">

						<button type="submit" class="btn btn-primary waves-light m-t-10" id="submitBtn" name="submitBtn">Submit</button>


					</div>

				</div>

				<div class="form-group">

					<div id="error"></div>

				</div>

			</form>


					</div>

				</div>

			</div>

		</div>

	</div>
</div>