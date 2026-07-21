@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
	.border {
		padding: 10px;
	}

	.section-row {
		border: 1px solid gray;
	    border-radius: 10px;
	    padding: 2rem 1rem;
	    width: 98%;
	    margin: auto;
	}
	
	#stories-div > div{
		position:relative;
	}

	#journey-div > div{
		position:relative;
	}

	#team-div > div{
		position:relative;
	}

	#addMoreJourneyBtn, #addMoreTeamBtn {
		display: inline-block;
		width: fit-content;
	}

	.remove-recent-awards{
		width: 38px;
	    height: 38px;
	    position: absolute;
	     background: #fff; 
	    display: flex;
	    justify-content: center;
	    align-items: center;
	    font-size: 22px;
	    color: red;
	    border: 1px solid red;
	    border-radius: 100%;
	    right: -14px;
	    top: -14px;
	}

	.remove-customer-stories {
		width: 38px;
	    height: 38px;
	    position: absolute;
	     background: #fff; 
	    display: flex;
	    justify-content: center;
	    align-items: center;
	    font-size: 22px;
	    color: red;
	    border: 1px solid red;
	    border-radius: 100%;
	    right: -14px;
	    top: -14px;
	}

	#stories-div {
		justify-content: space-between;
	    display: grid;
	    grid-template-columns: 22.5% 22.5% 22.5% 22.5%;
	    gap: 2%;
	}

	.stories-inner-div {
		display: flex;
	    flex-direction: column;
	    justify-content: center;
	    align-items: center;
	}

	.stories-inner-sub-div {
		display: block;
	    text-align: center;
	    margin: 16px 0;
	}
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
	<div id="kt_app_content_container" class="app-container  container-fluid ">

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_profile_details" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Banner</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_profile_details" class="collapse">				
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateCsrBanner') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $banner->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $banner->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $banner->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea rows="6" type="text" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $banner->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Desktop Banner Image (1920*800)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="desktopBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($banner->desktopBannerImage))
										        style="background-image: url('{{ getImg($banner->desktopBannerImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Banner Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#desktopBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Banner Image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->desktopBannerImage)? 'display:none':'' }}" id="desktopBannerImageRemoveBtn" onclick="removeMedia({field: '#desktopBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Banner Image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="desktopBannerImage" id="desktopBannerImage" value="{{ $banner->desktopBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="desktopBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Mobile Banner Image (480*462)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="mobileBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($banner->mobileBannerImage))
										        style="background-image: url('{{ getImg($banner->mobileBannerImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Banner Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#mobileBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Banner Image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->mobileBannerImage)? 'display:none':'' }}" id="mobileBannerImageRemoveBtn" onclick="removeMedia({field: '#mobileBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Banner Image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="mobileBannerImage" id="mobileBannerImage" value="{{ $banner->mobileBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="mobileBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_site_setting_general_details_submit">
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

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_customer_stories">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">About</h3>
				</div>
			</div>

			<div id="kt_customer_stories" class="collapse">				
				<form id="kt_customer_stories_form" class="form" action="{{ route('adminDoUpdateCsrAbout') }}">
					<div class="card-body border-top p-9">
						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($about) && $about->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($about) && $about->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>       
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $about->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Description</label>
								<textarea data-editor="true" data-height="200" rows="10" type="text" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $about->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>

							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (666*666)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="aboutImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->aboutImage))
										        style="background-image: url('{{ getImg($about->aboutImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#aboutImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->aboutImage)? 'display:none':'' }}" id="aboutImageRemoveBtn" onclick="removeMedia({field: '#aboutImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="aboutImage" id="aboutImage" value="{{ $about->aboutImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="aboutImageErr" class="text-danger"></span>
		                        </div>
							</div>

							<h2 class="mt-5 text-center">Left Section</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="leftSectionTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $about->section->left->title ?? null }}">
									<span id="leftSectionTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="leftSectionDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $about->section->left->description ?? null }}">
									<span id="leftSectionDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="leftSectionStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($about->section->left->status) && $about->section->left->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($about->section->left->status) && $about->section->left->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="leftSectionStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Vision Image (168*101)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="leftSectionImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($about->section->left->image))
											        style="background-image: url('{{ getImg($about->section->left->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#leftSectionImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($about->section->left->image)? 'display:none':'' }}" id="leftSectionImageRemoveBtn" onclick="removeMedia({field: '#leftSectionImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="leftSectionImage" id="leftSectionImage" value="{{ $about->section->left->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="leftSectionImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Right Section</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="rightSectionTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $about->section->right->title ?? null }}">
									<span id="rightSectionTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="rightSectionDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $about->section->right->description ?? null }}">
									<span id="rightSectionDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="rightSectionStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($about->section->right->status) && $about->section->right->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($about->section->right->status) && $about->section->right->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="rightSectionStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Vision Image (168*101)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="rightSectionImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($about->section->right->image))
											        style="background-image: url('{{ getImg($about->section->right->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#rightSectionImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($about->section->right->image)? 'display:none':'' }}" id="rightSectionImageRemoveBtn" onclick="removeMedia({field: '#rightSectionImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="rightSectionImage" id="rightSectionImage" value="{{ $about->section->right->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="rightSectionImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Description</label>
								<textarea data-editor="true" data-height="200" rows="10" type="text" name="lastDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $about->lastDescription ?? null }}</textarea>
								<span id="lastDescriptionErr" class="text-danger"></span>
							</div>

						</div>

					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_customer_stories_submit">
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

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section2" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Health & Wellness</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section2" class="collapse">				
				<form id="kt_about_section2_form" class="form" action="{{ route('adminDoUpdateCsrHealth') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($health->status) && $health->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($health->status) && $health->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $health->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Section 1</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="section1Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $health->sections->one->heading ?? null }}">
									<span id="section1HeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="section1Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($health->sections->one->status) && $health->sections->one->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($health->sections->one->status) && $health->sections->one->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="section1StatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (665*505)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="healthSection1ImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($health->sections->one->image))
											        style="background-image: url('{{ getImg($health->sections->one->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#healthSection1Image'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($health->sections->one->image)? 'display:none':'' }}" id="healthSection1ImageRemoveBtn" onclick="removeMedia({field: '#healthSection1Image', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="healthSection1Image" id="healthSection1Image" value="{{ $health->sections->one->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="healthSection1ImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="section1Description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $health->sections->one->description ?? null }}</textarea>
									<span id="section1DescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 1</label>
									<input type="text" name="section1Number1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->one->number1 ?? null }}">
									<span id="section1Number1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 1</label>
									<input type="text" name="section1Subtitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->one->subtitle1 ?? null }}">
									<span id="section1Subtitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 2</label>
									<input type="text" name="section1Number2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->one->number2 ?? null }}">
									<span id="section1Number2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 2</label>
									<input type="text" name="section1Subtitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->one->subtitle2 ?? null }}">
									<span id="section1Subtitle2Err" class="text-danger"></span>
								</div>

							</div>

							<h2 class="mt-5 text-center">Section 2</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="section2Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $health->sections->two->heading ?? null }}">
									<span id="section2HeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="section2Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($health->sections->two->status) && $health->sections->two->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($health->sections->two->status) && $health->sections->two->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="section2StatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (665*505)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="healthSection2ImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($health->sections->two->image))
											        style="background-image: url('{{ getImg($health->sections->two->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#healthSection2Image'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($health->sections->two->image)? 'display:none':'' }}" id="healthSection2ImageRemoveBtn" onclick="removeMedia({field: '#healthSection2Image', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="healthSection2Image" id="healthSection2Image" value="{{ $health->sections->two->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="healthSection2ImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="section2Description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $health->sections->two->description ?? null }}</textarea>
									<span id="section2DescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 1</label>
									<input type="text" name="section2Number1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->two->number1 ?? null }}">
									<span id="section2Number1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 1</label>
									<input type="text" name="section2Subtitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->two->subtitle1 ?? null }}">
									<span id="section2Subtitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 2</label>
									<input type="text" name="section2Number2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->two->number2 ?? null }}">
									<span id="section2Number2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 2</label>
									<input type="text" name="section2Subtitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->two->subtitle2 ?? null }}">
									<span id="section2Subtitle2Err" class="text-danger"></span>
								</div>

							</div>
							
							<h2 class="mt-5 text-center">Section 3</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="section3Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $health->sections->three->heading ?? null }}">
									<span id="section3HeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="section3Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($health->sections->three->status) && $health->sections->three->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($health->sections->three->status) && $health->sections->three->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="section3StatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (665*505)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="healthSection3ImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($health->sections->three->image))
											        style="background-image: url('{{ getImg($health->sections->three->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#healthSection3Image'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($health->sections->three->image)? 'display:none':'' }}" id="healthSection3ImageRemoveBtn" onclick="removeMedia({field: '#healthSection3Image', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="healthSection3Image" id="healthSection3Image" value="{{ $health->sections->three->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="healthSection3ImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="section3Description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $health->sections->three->description ?? null }}</textarea>
									<span id="section3DescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 1</label>
									<input type="text" name="section3Number1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->three->number1 ?? null }}">
									<span id="section3Number1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 1</label>
									<input type="text" name="section3Subtitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->three->subtitle1 ?? null }}">
									<span id="section3Subtitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Number 2</label>
									<input type="text" name="section3Number2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $health->sections->three->number2 ?? null }}">
									<span id="section3Number2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle 2</label>
									<input type="text" name="section3Subtitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $health->sections->three->subtitle2 ?? null }}">
									<span id="section3Subtitle2Err" class="text-danger"></span>
								</div>

							</div>
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section2_form_submit">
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

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section4" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Community Development</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section4" class="collapse">				
				<form id="kt_about_section4_form" class="form" action="{{ route('adminDoUpdateCsrCommunitiy') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($community->status) && $community->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($community->status) && $community->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $community->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Section 1</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="section1Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $community->sections->one->heading ?? null }}">
									<span id="section1HeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="section1Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($community->sections->one->status) && $community->sections->one->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($community->sections->one->status) && $community->sections->one->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="section1StatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (723*505)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="section1ImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($community->sections->one->image))
											        style="background-image: url('{{ getImg($community->sections->one->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#section1Image'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($community->sections->one->image)? 'display:none':'' }}" id="section1ImageRemoveBtn" onclick="removeMedia({field: '#section1Image', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="section1Image" id="section1Image" value="{{ $community->sections->one->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="section1ImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="section1Description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $community->sections->one->description ?? null }}</textarea>
									<span id="section1DescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Number</label>
									<input type="text" name="section1Number" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $community->sections->one->number ?? null }}">
									<span id="section1NumberErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle</label>
									<input type="text" name="section1Subtitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $community->sections->one->subtitle ?? null }}">
									<span id="section1SubtitleErr" class="text-danger"></span>
								</div>

							</div>

							<h2 class="mt-5 text-center">Section 2</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="section2Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $community->sections->two->heading ?? null }}">
									<span id="section2HeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="section2Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($community->sections->two->status) && $community->sections->two->status == '1'? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($community->sections->two->status) && $community->sections->two->status == '0'? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="section2StatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (723*505)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="section2ImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($community->sections->two->image))
											        style="background-image: url('{{ getImg($community->sections->two->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#section2Image'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($community->sections->two->image)? 'display:none':'' }}" id="section2ImageRemoveBtn" onclick="removeMedia({field: '#section2Image', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="section2Image" id="section2Image" value="{{ $community->sections->two->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="section2ImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="section2Description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $community->sections->two->description ?? null }}</textarea>
									<span id="section2DescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Number</label>
									<input type="text" name="section2Number" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Number" value="{{ $community->sections->two->number ?? null }}">
									<span id="section2NumberErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Subtitle</label>
									<input type="text" name="section2Subtitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Subtitle" value="{{ $community->sections->two->subtitle ?? null }}">
									<span id="section2SubtitleErr" class="text-danger"></span>
								</div>

							</div>
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section4_form_submit">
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

		<div class="card mb-5 mb-xl-10"   >
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_metaData">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Meta Data</h3>
				</div>
			</div>

			<div id="kt_metaData" class="collapse">				
				<form id="kt_metaData_form" class="form" action="{{ route('adminDoUpdateMetaData') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">   

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Meta Robots</label>
								<input type="text" name="metaRobots" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Robots" value="{{ $metaData->metaRobots ?? 'index, follow' }}">
								<span id="metaRobotsErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Meta Title</label>
								<input type="text" name="metaTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Title" value="{{ $metaData->metaTitle ?? null }}">
								<span id="metaTitleErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Meta Description</label>
								<textarea rows="2" type="text" name="metaDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Description">{{ $metaData->metaDescription ?? null }}</textarea>
								<span id="metaDescriptionErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Canonical Url</label>
								<input type="text" name="canonicalUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Canonical Url" value="{{ $metaData->canonicalUrl ?? null }}">
								<span id="canonicalUrlErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Og Title</label>
								<input type="text" name="ogTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Title" value="{{ $metaData->ogTitle ?? null }}">
								<span id="ogTitleErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Og Description</label>
								<textarea rows="2" type="text" name="ogDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Description">{{ $metaData->ogDescription ?? null }}</textarea>
								<span id="ogDescriptionErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Og Url</label>
								<input type="text" name="ogUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Url" value="{{ $metaData->ogUrl ?? null }}">
								<span id="ogUrlErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Twitter Title</label>
								<input type="text" name="twitterTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Twitter Title" value="{{ $metaData->twitterTitle ?? null }}">
								<span id="twitterTitleErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Twitter Description</label>
								<textarea rows="2" type="text" name="twitterDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Twitter Description">{{ $metaData->twitterDescription ?? null }}</textarea>
								<span id="twitterDescriptionErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Schema Data</label>
								<textarea rows="6" type="text" name="schemaData" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Schema Data">{{ $metaData->schemaData ?? null }}</textarea>
								<span id="schemaDataErr" class="text-danger"></span>
							</div>
							
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6">Og Image</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="ogImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($metaData->ogImage))
										        style="background-image: url('{{ getImg($metaData->ogImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change og image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#ogImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel og image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($metaData->ogImage)? 'display:none':'' }}" id="ogImageRemoveBtn" onclick="removeMedia({field: '#ogImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove og image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="ogImage" id="ogImage" value="{{ $metaData->ogImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="ogImageErr" class="text-danger"></span>
		                        </div>
							</div>

							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6">Twitter Image</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="twitterImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($metaData->twitterImage))
										        style="background-image: url('{{ getImg($metaData->twitterImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change twitter image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#twitterImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel twitter image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($metaData->twitterImage)? 'display:none':'' }}" id="twitterImageRemoveBtn" onclick="removeMedia({field: '#twitterImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove twitter image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="twitterImage" id="twitterImage" value="{{ $metaData->twitterImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="twitterImageErr" class="text-danger"></span>
		                        </div>
							</div>

							<input type="hidden" name="module" value="csrPage">
							<input type="hidden" name="contentId" value="">

						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_metaData_submit">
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

	</div>
</div>
	<script type="text/javascript">

		@if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

		const addMoreStories = (event) => {
			let totalStories = $("#stories-div").children().length;
			let newStories = (totalStories+1)-1;

			$("#stories-div").append(`
				<div id="award-${newStories}" class="mb-6 border">   
					
					<a onclick="removeRecentAwards('${newStories}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

					<div class="stories-inner-div">                        
						<label class="col-form-label fw-semibold fs-6 required">Image (335*311)</label>
						<div class="stories-inner-sub-div">
                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
								<div id="whoWeAreImage${newStories}Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
								</div>
								
								<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#whoWeAreImage${newStories}'})">
									<i class="ki-outline ki-pencil fs-7"></i>
								</label>

								<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<span style="display:none" id="whoWeAreImage${newStories}RemoveBtn" onclick="removeMedia({field: '#whoWeAreImage${newStories}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<input type="hidden" name="whoWeAreImage[]" id="whoWeAreImage${newStories}" value="">
							</div>
							<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
							<span id="whoWeAreImage_${newStories}Err" class="text-danger"></span>
                        </div>
					</div>
				</div>
			`);

		}

		const removeRecentAwards = (id) => {

			swal.fire({
		        title: "Are you sure?",
		        text: "Would you like to delete",
		        icon: 'warning',
		        showCancelButton: true,
		        confirmButtonColor: '#DD6B55',
		        confirmButtonText: 'Yes, delete it!',
		        cancelButtonText: "No, cancel",
		    }).then((res => {
		        if (res.isConfirmed) {
		           let totalStories = $("#stories-div").children().length;
					if (totalStories > 1) {
						$("#award-"+id).remove();
					} else {
						toastr.error("Sorry, deleting all images is not possible.");
					}		             
		        }
		    }));
		}

		//Journey
		const addMoreJourney = (event) => {
			let totalJourney = $("#journey-div").children().length;
			let newJourney = (totalJourney+1)-1;

			$("#journey-div").append(`
				<div id="journey-${newJourney}" class="row mb-6 border">   
					
					<a onclick="removeRecentJourney('${newJourney}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

					<div class="col-lg-6">                        
						<label class="col-form-label fw-semibold fs-6 required">Title</label>
						<input type="text" name="journeyName[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="">
						<span id="journeyName_${newJourney}Err" class="text-danger"></span>
					</div>

					<div class="col-lg-3">                        
						<label class="col-form-label fw-semibold fs-6 required">Image (665*479)</label>
						<div>
                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
								<div id="journeyImage${newJourney}Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
								</div>
								
								<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#journeyImage${newJourney}'})">
									<i class="ki-outline ki-pencil fs-7"></i>
								</label>

								<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<span style="display:none" id="journeyImage${newJourney}RemoveBtn" onclick="removeMedia({field: '#journeyImage${newJourney}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<input type="hidden" name="journeyImage[]" id="journeyImage${newJourney}" value="">
							</div>
							<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
							<span id="journeyImage_${newJourney}Err" class="text-danger"></span>
                        </div>
					</div>

					<div class="col-lg-12">                        
						<label class="col-form-label fw-semibold fs-6 required">Description</label>
						<textarea rows="6" type="text" name="journeyDescription[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description"></textarea>
						<span id="journeyDescription_${newJourney}Err" class="text-danger"></span>
					</div>
				</div>
			`);
		}

		const removeRecentJourney = (id) => {

			swal.fire({
		        title: "Are you sure?",
		        text: "Would you like to delete",
		        icon: 'warning',
		        showCancelButton: true,
		        confirmButtonColor: '#DD6B55',
		        confirmButtonText: 'Yes, delete it!',
		        cancelButtonText: "No, cancel",
		    }).then((res => {
		        if (res.isConfirmed) {
		           let totalJourney = $("#journey-div").children().length;
					if (totalJourney > 1) {
						$("#journey-"+id).remove();
					} else {
						toastr.error("Sorry, deleting all is not possible.");
					}		             
		        }
		    }));
		}

		//Team
		const addMoreTeam = (event) => {
			let totalTeam = $("#team-div").children().length;
			let newTeam = (totalTeam+1)-1;

			$("#team-div").append(`
				<div id="team-${newTeam}" class="row mb-6 border">   
					
					<a onclick="removeTeam('${newTeam}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-customer-stories"></span></a>

					<div id="team-${newTeam}" class="row mb-6 border">                    
						<div class="col-lg-6">                        
							<label class="col-form-label fw-semibold fs-6 required">Name</label>
							<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="">
							<span id="name_${newTeam}Err" class="text-danger"></span>
						</div>
						<div class="col-lg-6">                        
							<label class="col-form-label fw-semibold fs-6 required">Designation</label>
							<input type="text" name="designation[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Designation" value="">
							<span id="designation_${newTeam}Err" class="text-danger"></span>
						</div>
						<div class="col-lg-3">                        
							<label class="col-form-label fw-semibold fs-6 required">Image (276*385)</label>
							<div>
	                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
									<div id="teamImage${newTeam}Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
									</div>
									
									<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#teamImage${newTeam}'})">
										<i class="ki-outline ki-pencil fs-7"></i>
									</label>

									<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
										<i class="ki-outline ki-cross fs-2"></i>                            
									</span>

									<span style="display:none" id="teamImage${newTeam}RemoveBtn" onclick="removeMedia({field: '#teamImage${newTeam}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
										<i class="ki-outline ki-cross fs-2"></i>                            
									</span>

									<input type="hidden" name="teamImage[]" id="teamImage${newTeam}" value="">
								</div>
								<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
								<span id="teamImage_${newTeam}Err" class="text-danger"></span>
	                        </div>
						</div>
					</div>
				</div>
			`);

		}

		const removeTeam = (id) => {

			swal.fire({
		        title: "Are you sure?",
		        text: "Would you like to delete",
		        icon: 'warning',
		        showCancelButton: true,
		        confirmButtonColor: '#DD6B55',
		        confirmButtonText: 'Yes, delete it!',
		        cancelButtonText: "No, cancel",
		    }).then((res => {
		        if (res.isConfirmed) {
		           let totalJourney = $("#team-div").children().length;
					if (totalJourney > 1) {
						$("#team-"+id).remove();
					} else {
						toastr.error("Sorry, deleting all is not possible.");
					}		             
		        }
		    }));
		}
	</script>

	<!--begin::Custom Javascript(used for this page only)-->
	<script src="{{ asset('public/backend') }}/js/admin/csrPage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection