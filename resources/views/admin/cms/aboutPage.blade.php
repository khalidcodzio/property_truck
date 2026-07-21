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
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateAboutBanner') }}">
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
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#desktopBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->desktopBannerImage)? 'display:none':'' }}" id="desktopBannerImageRemoveBtn" onclick="removeMedia({field: '#desktopBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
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
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#mobileBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->mobileBannerImage)? 'display:none':'' }}" id="mobileBannerImageRemoveBtn" onclick="removeMedia({field: '#mobileBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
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
					<h3 class="fw-bold m-0">Who We Are</h3>
				</div>
			</div>

			<div id="kt_customer_stories" class="collapse">				
				<form id="kt_customer_stories_form" class="form" action="{{ route('adminDoUpdateAboutWhoWeAre') }}">
					<div class="card-body border-top p-9">
						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($whoWeAre) && $whoWeAre->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($whoWeAre) && $whoWeAre->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>         
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $whoWeAre->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Description</label>
								<textarea data-editor="true" data-height="200" type="text" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $whoWeAre->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>
						</div>

						<div id="stories-div">
							@if(!empty($whoWeAre->images))
							@php $cs=0; @endphp
							@foreach($whoWeAre->images as $image)
							<div id="award-{{ $cs }}" class="mb-6 border">
								<a onclick="removeRecentAwards('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>
								<div class="stories-inner-div">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (760*389)</label>
									<div class="stories-inner-sub-div">
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="whoWeAreImage{{ $cs }}Display" class="image-input-wrapper w-125px h-125px"
												@if(isset($image->image))
											        style="background-image: url('{{ getImg($image->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#whoWeAreImage{{ $cs }}'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($image->image)? 'display:none':'' }}" id="whoWeAreImage{{ $cs }}RemoveBtn" onclick="removeMedia({field: '#whoWeAreImage{{ $cs }}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="whoWeAreImage[]" id="whoWeAreImage{{ $cs }}" value="{{ $image->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="whoWeAreImage_{{ $cs }}Err" class="text-danger"></span>
			                        </div>
								</div>
							</div>
							@php $cs++; @endphp
							@endforeach
							@else
							<div id="award-0" class="mb-6 border">
								<div class="stories-inner-div">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (760*389)</label>
									<div class="stories-inner-sub-div">
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="whoWeAreImage0Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#whoWeAreImage0'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="display:none" id="whoWeAreImage0RemoveBtn" onclick="removeMedia({field: '#whoWeAreImage0', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="whoWeAreImage[]" id="whoWeAreImage0" value="">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="whoWeAreImage_0Err" class="text-danger"></span>
			                        </div>
								</div>
							</div>
							@endif
						</div>

						<button onclick="addMoreStories(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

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
					<h3 class="fw-bold m-0">Our Purpose</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section2" class="collapse">				
				<form id="kt_about_section2_form" class="form" action="{{ route('adminDoUpdateAboutPurpose') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($value->status) && $value->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($value->status) && $value->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $value->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Vision</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="visionHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $value->vision->heading ?? null }}">
									<span id="visionHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Vision Image (94*92)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="visionImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->vision->image))
											        style="background-image: url('{{ getImg($value->vision->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#visionImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($value->vision->image)? 'display:none':'' }}" id="visionImageRemoveBtn" onclick="removeMedia({field: '#visionImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="visionImage" id="visionImage" value="{{ $value->vision->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="visionImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="visionDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $value->vision->description ?? null }}</textarea>
									<span id="visionDescriptionErr" class="text-danger"></span>
								</div>

							</div>

							<h2 class="mt-5 text-center">Mission</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="missionHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $value->mission->heading ?? null }}">
									<span id="missionHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Mission Image (94*92)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="missionImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->mission->image))
											        style="background-image: url('{{ getImg($value->mission->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#missionImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($value->mission->image)? 'display:none':'' }}" id="missionImageRemoveBtn" onclick="removeMedia({field: '#missionImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="missionImage" id="missionImage" value="{{ $value->mission->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="missionImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="missionDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $value->mission->description ?? null }}</textarea>
									<span id="missionDescriptionErr" class="text-danger"></span>
								</div>

							</div>

							<h2 class="mt-5 text-center">Values</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="valueHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $value->value->heading ?? null }}">
									<span id="valueHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Value Image (94*92)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="valueImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->value->image))
											        style="background-image: url('{{ getImg($value->value->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#valueImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($value->value->image)? 'display:none':'' }}" id="valueImageRemoveBtn" onclick="removeMedia({field: '#valueImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="valueImage" id="valueImage" value="{{ $value->value->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="valueImageErr" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="valueDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $value->value->description ?? null }}</textarea>
									<span id="valueDescriptionErr" class="text-danger"></span>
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
					<h3 class="fw-bold m-0">Company Profile</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section4" class="collapse">				
				<form id="kt_about_section4_form" class="form" action="{{ route('adminDoUpdateAboutCompanyProfile') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($companyProfile->status) && $value->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($companyProfile->status) && $value->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $companyProfile->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Leadership</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="leadershipStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($companyProfile->leadership->status) && $companyProfile->leadership->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($companyProfile->leadership->status) && $companyProfile->leadership->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="leadershipStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="leadershipHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $companyProfile->leadership->heading ?? null }}">
									<span id="leadershipHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Leader Name</label>
									<input type="text" name="leaderName1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Leader Name" value="{{ $companyProfile->leadership->name1 ?? null }}">
									<span id="leaderName1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Designation</label>
									<input type="text" name="leaderDesignation1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Leader Designation" value="{{ $companyProfile->leadership->designation1 ?? null }}">
									<span id="leaderDesignation1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea rows="6" type="text" name="leaderDescription1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $companyProfile->leadership->description1 ?? null }}</textarea>
									<span id="leaderDescription1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (276*385)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="leaderImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->vision->image))
											        style="background-image: url('{{ getImg($companyProfile->leadership->image1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#leaderImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($companyProfile->leadership->image1)? 'display:none':'' }}" id="leaderImage1RemoveBtn" onclick="removeMedia({field: '#leaderImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="leaderImage1" id="leaderImage1" value="{{ $companyProfile->leadership->image1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="leaderImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Leader Name</label>
									<input type="text" name="leaderName2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Leader Name" value="{{ $companyProfile->leadership->name2 ?? null }}">
									<span id="leaderName2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Designation</label>
									<input type="text" name="leaderDesignation2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Leader Designation" value="{{ $companyProfile->leadership->designation2 ?? null }}">
									<span id="leaderDesignation2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea rows="6" type="text" name="leaderDescription2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $companyProfile->leadership->description2 ?? null }}</textarea>
									<span id="leaderDescription2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (276*385)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="leaderImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->vision->image))
											        style="background-image: url('{{ getImg($companyProfile->leadership->image2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#leaderImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($companyProfile->leadership->image2)? 'display:none':'' }}" id="leaderImage2RemoveBtn" onclick="removeMedia({field: '#leaderImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="leaderImage2" id="leaderImage2" value="{{ $companyProfile->leadership->image2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="leaderImage2Err" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Our Journey</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="journeyStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($companyProfile->journey->status) && $companyProfile->journey->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($companyProfile->journey->status) && $companyProfile->journey->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="journeyStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="journeyHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $companyProfile->journey->heading ?? null }}">
									<span id="journeyHeadingErr" class="text-danger"></span>
								</div>

								<div id="journey-div" class="mt-5">
									@if(!empty($companyProfile->journey->list))
									@php $cs=0; @endphp
									@foreach($companyProfile->journey->list as $list)
									<div id="journey-{{ $cs }}" class="row mb-6 border">   

										<a onclick="removeRecentJourney('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Name</label>
											<input type="text" name="journeyName[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $list->name ?? null }}">
											<span id="journeyName_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-3">                        
											<label class="col-form-label fw-semibold fs-6 required">Image (665*443)</label>
											<div>
					                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
													<div id="journeyImage{{ $cs }}Display" class="image-input-wrapper w-125px h-125px"
														@if(isset($list->image))
													        style="background-image: url('{{ getImg($list->image) }}')"
													    @else
													    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
													    @endif>
													</div>
													
													<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#journeyImage{{ $cs }}'})">
														<i class="ki-outline ki-pencil fs-7"></i>
													</label>

													<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<span style="{{ !isset($list->image)? 'display:none':'' }}" id="journeyImage{{ $cs }}RemoveBtn" onclick="removeMedia({field: '#journeyImage{{ $cs }}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<input type="hidden" name="journeyImage[]" id="journeyImage{{ $cs }}" value="{{ $list->image ?? null }}">
												</div>
												<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
												<span id="journeyImage_{{ $cs }}Err" class="text-danger"></span>
					                        </div>
										</div>
										<div class="col-lg-12">                        
											<label class="col-form-label fw-semibold fs-6 required">Description</label>
											<textarea rows="6" type="text" name="journeyDescription[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $list->description }}</textarea>
											<span id="journeyDescription_0Err" class="text-danger"></span>
										</div>
									</div>
									@php $cs++; @endphp
									@endforeach
									@else
									<div id="journey-0" class="row mb-6 border">                    
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Name</label>
											<input type="text" name="journeyName[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="">
											<span id="journeyName_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-3">                        
											<label class="col-form-label fw-semibold fs-6 required">Image (665*443)</label>
											<div>
					                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
													<div id="journeyImage0Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
													</div>
													
													<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#journeyImage0'})">
														<i class="ki-outline ki-pencil fs-7"></i>
													</label>

													<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<span style="display:none" id="journeyImage0RemoveBtn" onclick="removeMedia({field: '#journeyImage0', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<input type="hidden" name="journeyImage[]" id="journeyImage0" value="">
												</div>
												<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
												<span id="journeyImage_0Err" class="text-danger"></span>
					                        </div>
										</div>
										<div class="col-lg-12">                        
											<label class="col-form-label fw-semibold fs-6 required">Description</label>
											<textarea rows="6" type="text" name="journeyDescription[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description"></textarea>
											<span id="journeyDescription_0Err" class="text-danger"></span>
										</div>
									</div>
									@endif
								</div>
								
								<button id="addMoreJourneyBtn" onclick="addMoreJourney(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

							</div>

							<h2 class="mt-5 text-center">Team</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="teamStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($companyProfile->team->status) && $companyProfile->team->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($companyProfile->team->status) && $companyProfile->team->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="teamStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="teamHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $companyProfile->team->heading ?? null }}">
									<span id="teamHeadingErr" class="text-danger"></span>
								</div>

								<div id="team-div" class="mt-5">
									@if(!empty($companyProfile->team->list))
									@php $cs=0; @endphp
									@foreach($companyProfile->team->list as $list)
									<div id="team-{{ $cs }}" class="row mb-6 border">   

										<a onclick="removeTeam('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-customer-stories"></span></a>

										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Name</label>
											<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $list->name ?? null }}">
											<span id="name_{{ $cs }}Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Designation</label>
											<textarea rows="6" type="text" name="designation[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $list->designation }}</textarea>
											<span id="designation_{{ $cs }}Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6">External Link</label>
											<input type="text" name="externalLink[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="External Link" value="{{ $list->externalLink ?? null }}">
											<span id="externalLink_{{ $cs }}Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Image (281*392)</label>
											<div>
					                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
													<div id="teamImage{{ $cs }}Display" class="image-input-wrapper w-125px h-125px"
														@if(isset($list->image))
													        style="background-image: url('{{ getImg($list->image) }}')"
													    @else
													    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
													    @endif>
													</div>
													
													<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#teamImage{{ $cs }}'})">
														<i class="ki-outline ki-pencil fs-7"></i>
													</label>

													<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<span style="{{ !isset($list->image)? 'display:none':'' }}" id="teamImage{{ $cs }}RemoveBtn" onclick="removeMedia({field: '#teamImage{{ $cs }}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<input type="hidden" name="teamImage[]" id="teamImage{{ $cs }}" value="{{ $list->image ?? null }}">
												</div>
												<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
												<span id="teamImage_{{ $cs }}Err" class="text-danger"></span>
					                        </div>
										</div>
									</div>
									@php $cs++; @endphp
									@endforeach
									@else
									<div id="team-0" class="row mb-6 border">                    
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Name</label>
											<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="">
											<span id="name_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Designation</label>
											<input type="text" name="designation[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Designation" value="">
											<span id="designation_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6">External Link</label>
											<input type="text" name="externalLink[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="External Link" value="">
											<span id="externalLink_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Image (281*392)</label>
											<div>
					                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
													<div id="teamImage0Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
													</div>
													
													<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#teamImage0'})">
														<i class="ki-outline ki-pencil fs-7"></i>
													</label>

													<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<span style="display:none" id="teamImage0RemoveBtn" onclick="removeMedia({field: '#teamImage0', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
														<i class="ki-outline ki-cross fs-2"></i>                            
													</span>

													<input type="hidden" name="teamImage[]" id="teamImage0" value="">
												</div>
												<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
												<span id="teamImage_0Err" class="text-danger"></span>
					                        </div>
										</div>
									</div>
									@endif
								</div>
								
								<button id="addMoreTeamBtn" onclick="addMoreTeam(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

							</div>

							<h2 class="mt-5 text-center">Brand Story</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="brandStoryStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($companyProfile->brandStory->status) && $companyProfile->brandStory->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($companyProfile->brandStory->status) && $companyProfile->brandStory->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="brandStoryStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="brandStoryHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $companyProfile->brandStory->heading ?? null }}">
									<span id="brandStoryHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="brandStoryDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $companyProfile->brandStory->description ?? null }}</textarea>
									<span id="brandStoryDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*394)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="brandStoryImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($value->value->image))
											        style="background-image: url('{{ getImg($companyProfile->brandStory->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#brandStoryImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($companyProfile->brandStory->image)? 'display:none':'' }}" id="brandStoryImageRemoveBtn" onclick="removeMedia({field: '#brandStoryImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="brandStoryImage" id="brandStoryImage" value="{{ $companyProfile->brandStory->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="brandStoryImageErr" class="text-danger"></span>
			                        </div>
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

							<input type="hidden" name="module" value="aboutPage">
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
						<label class="col-form-label fw-semibold fs-6 required">Image (760*389)</label>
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
						<label class="col-form-label fw-semibold fs-6 required">Image (665*443)</label>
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
						<div class="col-lg-6">                        
							<label class="col-form-label fw-semibold fs-6">External Link</label>
							<input type="text" name="externalLink[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="External Link" value="">
							<span id="externalLink_${newTeam}Err" class="text-danger"></span>
						</div>
						<div class="col-lg-6">                        
							<label class="col-form-label fw-semibold fs-6 required">Image (281*392)</label>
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
	<script src="{{ asset('public/backend') }}/js/admin/aboutPage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection