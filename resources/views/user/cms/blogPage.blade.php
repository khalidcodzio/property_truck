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
					<h3 class="fw-bold m-0">Blog CMS</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_profile_details" class="collapse">				
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateBlogCms') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ (isset($cms) && $cms->status == 1)? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ (isset($cms) && $cms->status == 0)? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $cms->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea rows="6" type="text" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $cms->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Desktop Banner Image (1920*800)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="desktopBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($cms->desktopBannerImage))
										        style="background-image: url('{{ getImg($cms->desktopBannerImage) }}')"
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

										<span style="{{ !isset($cms->desktopBannerImage)? 'display:none':'' }}" id="desktopBannerImageRemoveBtn" onclick="removeMedia({field: '#desktopBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="desktopBannerImage" id="desktopBannerImage" value="{{ $cms->desktopBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="desktopBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Mobile Banner Image (480*541)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="mobileBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($cms->mobileBannerImage))
										        style="background-image: url('{{ getImg($cms->mobileBannerImage) }}')"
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

										<span style="{{ !isset($cms->mobileBannerImage)? 'display:none':'' }}" id="mobileBannerImageRemoveBtn" onclick="removeMedia({field: '#mobileBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="mobileBannerImage" id="mobileBannerImage" value="{{ $cms->mobileBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="mobileBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>

							<h2 class="mt-5 text-center">Commitment</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="commitmentStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($cms->commitment->status) && $cms->commitment->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($cms->commitment->status) && $cms->commitment->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="commitmentStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="commitmentHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $cms->commitment->heading ?? null }}">
									<span id="commitmentHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="commitmentTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $cms->commitment->title ?? null }}">
									<span id="commitmentTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Button</label>
									<input type="text" name="commitmentButton" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button" value="{{ $cms->commitment->button ?? null }}">
									<span id="commitmentButtonErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Button Link</label>
									<input type="text" name="commitmentButtonLink" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button Link" value="{{ $cms->commitment->buttonLink ?? null }}">
									<span id="commitmentButtonLinkErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<textarea name="commitmentDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $cms->commitment->description ?? null }}</textarea>
									<span id="commitmentDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Background Image (299*417)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="commitmentImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($cms->commitment->image))
											        style="background-image: url('{{ getImg($cms->commitment->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change background image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#commitmentImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel background image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($cms->commitment->image)? 'display:none':'' }}" id="commitmentImageRemoveBtn" onclick="removeMedia({field: '#commitmentImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove background image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="commitmentImage" id="commitmentImage" value="{{ $cms->commitment->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="commitmentImageErr" class="text-danger"></span>
			                        </div>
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

							<input type="hidden" name="module" value="blogPage">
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
	<script src="{{ asset('public/backend') }}/js/admin/aboutPage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection