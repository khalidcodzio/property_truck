@extends('user.vwUserMaster')

@section('content')

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >


	<!--begin::Content container-->
	<div id="kt_app_content_container" class="app-container  container-fluid ">

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_profile_details" aria-expanded="true" aria-controls="kt_account_profile_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Profile Details</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_profile_details" class="collapse show">				
				<form id="kt_account_profile_details_form" class="form" action="{{ route('userProfileUpdate') }}">
					<div class="card-body border-top p-9">

								<div class="row mb-6">                    
									<label class="col-lg-3 col-form-label required fw-semibold fs-6">Full Name</label>
									<div class="col-lg-9">                        
										<div class="row">
											<div class="col-lg-12 fv-row">
												<input type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $user->name }}" />
												<span id="nameErr" class="text-danger"></span>
											</div>                            
										</div>
									</div>                    
								</div>

								<div class="row mb-6">                    
									<label class="col-lg-3 col-form-label fw-semibold fs-6">Email</label>
									<div class="col-lg-9">                        
										<div class="row">
											<div class="col-lg-12 fv-row">
												<input disabled type="text" name="email" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Email Address" value="{{ $user->email }}" />
											</div>                            
										</div>
									</div>                    
								</div>

								<div class="row mb-6">                    
									<label class="col-lg-3 col-form-label fw-semibold fs-6">
									<span class="">Phone Number</span>
									<span class="ms-1"  data-bs-toggle="tooltip" title="Phone number must be active" >
										<i class="ki-outline ki-information-5 text-gray-500 fs-6"></i></span>
									</label>                    

									<div class="col-lg-9 fv-row">
										<input type="tel" name="phoneNumber" class="form-control form-control-lg form-control-solid" placeholder="Phone number" value="{{ $user->phone }}" />
										<span id="phoneNumberErr" class="text-danger"></span>
									</div>                   
								</div>                								
						</div>

						<div class="d-flex justify-content-end py-6 px-9">
							<button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">
								<span class="indicator-label">Save Changes</span>
	                            <span class="indicator-progress">
	                            	Please wait...    
	                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
	                            </span>
							</button>
						</div>            
					</form>
				</div>
			</div>

			<div class="card  mb-5 mb-xl-10"   >
				<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_signin_method">
					<div class="card-title m-0">
						<h3 class="fw-bold m-0">Sign-in Method</h3>
					</div>
				</div>

				<div id="kt_account_settings_signin_method" class="collapse show">
					<div class="card-body border-top p-9">
						<div class="d-flex flex-wrap align-items-center">
							<div id="kt_signin_email">
								<div class="fs-6 fw-bold mb-1">Email Address</div>
								<div class="fw-semibold text-gray-600">{{ $user->email }}</div>
							</div>							
							<div id="kt_signin_email_edit" class="flex-row-fluid d-none">
								<form id="kt_signin_change_email" class="form" action="{{ route('userProfileEmailUpdate') }}">
									<div class="row mb-6">
										<div class="col-lg-6 mb-4 mb-lg-0">
											<div class="fv-row mb-0">
												<label for="emailAddress" class="form-label fs-6 fw-bold mb-3">Enter New Email Address</label>
												<input type="email" class="form-control form-control-lg form-control-solid" id="emailAddress" placeholder="Email Address" name="emailAddress" value="" />
												<span id="emailAddressErr" class="text-danger"></span>
											</div>
										</div>
										<div class="col-lg-6">
											<div class="fv-row mb-0">
												<label for="confirmEmailPassword" class="form-label fs-6 fw-bold mb-3">Confirm Password</label>
												<input type="password" class="form-control form-control-lg form-control-solid" name="confirmEmailPassword" id="confirmEmailPassword" placeholder="Confirm Password" />
												<span id="confirmEmailPasswordErr" class="text-danger"></span>
											</div>
										</div>
									</div>
									<div class="d-flex">
										<button id="kt_signin_change_email_submit" type="submit" class="btn btn-primary  me-2 px-6">
											<span class="indicator-label">Update Email</span>
				                            <span class="indicator-progress">
				                            	Please wait...    
				                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
				                            </span>
										</button>
										<button id="kt_signin_cancel" type="button" class="btn btn-color-gray-400 btn-active-light-primary px-6">Cancel</button>
									</div>
								</form>
							</div>
							<div id="kt_signin_email_button" class="ms-auto">
								<button class="btn btn-light btn-active-light-primary">Change Email</button>
							</div>
						</div>

						<div class="separator separator-dashed my-6"></div>

						<div class="d-flex flex-wrap align-items-center mb-10">							
							<div id="kt_signin_password">
								<div class="fs-6 fw-bold mb-1">Password</div>
								<div class="fw-semibold text-gray-600">************</div>
							</div>
							<div id="kt_signin_password_edit" class="flex-row-fluid d-none">								
								<form id="kt_signin_change_password" class="form" action="{{ route('userProfilePasswordUpdate') }}">
									<div class="row mb-1">
										<div class="col-lg-4">
											<div class="fv-row mb-0">
												<label for="currentPassword" class="form-label fs-6 fw-bold mb-3">Current Password</label>
												<input type="password" class="form-control form-control-lg form-control-solid " name="currentPassword" id="currentPassword" />
												<span id="currentPasswordErr" class="text-danger"></span>
											</div>
										</div>

										<div class="col-lg-4">
											<div class="fv-row mb-0">
												<label for="newPassword" class="form-label fs-6 fw-bold mb-3">New Password</label>
												<input type="password" class="form-control form-control-lg form-control-solid " name="newPassword" id="newPassword" />
												<span id="newPasswordErr" class="text-danger"></span>
											</div>
										</div>

										<div class="col-lg-4">
											<div class="fv-row mb-0">
												<label for="confirmPassword" class="form-label fs-6 fw-bold mb-3">Confirm New Password</label>
												<input type="password" class="form-control form-control-lg form-control-solid " name="confirmPassword" id="confirmPassword" />
												<span id="confirmPasswordErr" class="text-danger"></span>
											</div>
										</div>
									</div>

									<div class="form-text mb-5"></div>

									<div class="d-flex">
										<button id="kt_password_submit" type="submit" class="btn btn-primary me-2 px-6">
											<span class="indicator-label">Update Password</span>
				                            <span class="indicator-progress">
				                            	Please wait...    
				                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
				                            </span>
										</button>
										<button id="kt_password_cancel" type="button" class="btn btn-color-gray-400 btn-active-light-primary px-6">Cancel</button>
									</div>
								</form>
							</div>

							<div id="kt_signin_password_button" class="ms-auto">
								<button class="btn btn-light btn-active-light-primary">Reset Password</button>
							</div>
						</div>
					</div>					
				</div>
			</div>
		</div>		
	</div>

	<!--begin::Custom Javascript(used for this page only)-->
	<script src="{{ asset('public/backend') }}/js/admin/account-settings.js?v={{ env('ASSET_VERSION') }}"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/signin-methods.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection