<?php

namespace App\Http\Controllers\admin;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\AdminModel;
use App\Models\LeadModel;
use App\Models\ProjectModel;
use App\Models\PropertyModel;

class Lead extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'lead')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Leads',
			'pageTitle' => 'Leads',
			'menu' => 'leads',
		);

		return view('admin/lead/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'lead')){
				$response = array(
			        "draw" => intval($draw),
			        "iTotalRecords" => 0,
			        "iTotalDisplayRecords" => 0,
			        "aaData" => []
			    );

			    echo json_encode($response);
			    exit;
			}
			
		    $start = $request->get("start");
		    $rowperpage = $request->get("length"); // Rows display per page
		    $inputName = $request->get('field');

		    $singleDelUrl = route('adminDeleteLead');

		    //get type
		    $columnIndex_arr = $request->get('order');
		    $columnName_arr = $request->get('columns');
		    $order_arr = $request->get('order');
		    $search_arr = $request->get('search');

		    $columnIndex = isset($columnIndex_arr[0]['column'])? $columnIndex_arr[0]['column']:''; // Column index
		    $columnName = !empty($columnIndex)? $columnName_arr[$columnIndex]['data']:''; // Column name
		    $columnSortOrder = !empty($order_arr)? $order_arr[0]['dir']:''; // asc or desc
		    $searchValue = $search_arr['value']; // Search value

		     // Total records
		    $totalRecords = LeadModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = LeadModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('leads.enquiryType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.page', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.phone', 'like', '%' . $searchValue . '%');

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = LeadModel::select('leads.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('leads.enquiryType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.page', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.phone', 'like', '%' . $searchValue . '%');

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('leads.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $viewUrl =route('adminViewLead', $id);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">
									
									<div class="menu-item">
										<a title="View" href="'.$viewUrl.'" class="menu-link px-3">
											<span class="menu-icon"><i class="ki-outline ki-eye fs-2"></i></span>
										</a>
									</div>
									
									<div class="menu-item">
										<a title="Delete" href="javascript:void(0)" data-url="'.$singleDelUrl.'" onclick="deleteData(this)" data-id="'.$id.'" class="menu-link text-danger px-3">
											<span class="menu-icon"><i class="ki-outline ki-trash fs-2"></i></span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</td>';

					if ($record->enquiryType == 'property') {
						$enquiryType = '<div class="badge badge-success">Property</div>';
						$propertyData = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
				    	->join('cities', 'properties.cityId', '=', 'cities.id')
				    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
				    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
				    	->where('properties.id', $record->propertyId)->first();

						$viewUrl = route('propertyDetailPage', ['city' => $propertyData->citySlug, 'property' => $propertyData->slug]);
					} else {
						$enquiryType = '<div class="badge badge-primary">Project</div>';
						
						$propertyData = ProjectModel::where('id', $record->propertyId)->first();
						$viewUrl = route('projectDetailPage', $propertyData->slug);
					}

					$propertyId = '<a target="_blank" href="'.$viewUrl.'">View</a>';


			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"enquiryType" => $enquiryType,
			          	"propertyId" => $propertyId,
			          	"page" => $record->page,
			          	"name" => $record->name,
			          	"email" => $record->email,
			          	"phone" => $record->phone,
			          	"created_at" => date('d-m-Y', strtotime($record->created_at)),
			          	"action" => $action
			        );
			    }
		    }

		    $response = array(
		        "draw" => intval($draw),
		        "iTotalRecords" => $totalRecords,
		        "iTotalDisplayRecords" => $totalRecordswithFilter,
		        "aaData" => $data_arr
		    );

		    echo json_encode($response);
		    exit;

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function view($id) {

		if (!can('read', 'lead')){
			return redirect(route('adminLead'));
		}

		//check if lead exist

		$lead = LeadModel::where('id', $id)->first();

		if (empty($lead)) {
			return redirect(route('adminLead'));
		}

		if ($lead->enquiryType == 'property') {
			$propertyData = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
	    	->join('cities', 'properties.cityId', '=', 'cities.id')
	    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
	    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
	    	->where('properties.id', $lead->propertyId)->first();
			$viewUrl = route('propertyDetailPage', ['city' => $propertyData->citySlug, 'property' => $propertyData->slug]);
		} else {
			$propertyData = ProjectModel::where('id', $lead->propertyId)->first();
			$viewUrl = route('projectDetailPage', $propertyData->slug);
		}

		// echo "<pre>";
		// print_r($propertyData);
		// die();

		$data = array(
			'title' => 'Lead',
			'pageTitle' => 'Lead',
			'menu' => 'leads',
			'allowMedia' => false,
			'editor' => false,
			'lead' => $lead,
			'propertyData' => $propertyData,
			'viewUrl' => $viewUrl,
		);

		return view('admin/lead/view', $data);
	}

	public function add(Request $request) {

		if (!can('create', 'project')){
			return redirect(route('adminLead'));
		}

		$data = array(
			'title' => 'Lead',
			'pageTitle' => 'Lead',
			'menu' => 'leads',
			'allowMedia' => true,
			'editor' => true,
		);

		return view('admin/lead/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'project')){
			return redirect(route('adminLead'));
		}

		$getData = LeadModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminLead'));
		}

		$amenitySection = json_decode($getData->amenitySection);
		$selectedAmenityIds = json_decode($getData->amenitySection)->amenities ?? [];
		$amenityList = [];

		if (!empty($selectedAmenityIds)) {
		    $amenityList = AmenityModel::whereIn('id', $selectedAmenityIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedAmenityIds) . ")")
		        ->get();
		}

		$aboutSection = json_decode($getData->aboutSection);
		$locationSection = json_decode($getData->locationSection);
		$videoSection = json_decode($getData->videoSection);
		$gallerySection = json_decode($getData->gallerySection);

		// echo "<pre>";
		// print_r($gallerySection);
		// die();

		$data = array(
			'title' => 'Lead',
			'pageTitle' => 'Lead',
			'menu' => 'leads',
			'allowMedia' => true,
			'editor' => true,
			'project' => $getData,

			'thumbnailImg' => getImgNew($getData->thumbnail),

			'image1' => getImgNew($getData->image1),
			'image2' => getImgNew($getData->image2),
			'image3' => getImgNew($getData->image3),
			'image4' => getImgNew($getData->image4),

			'aboutSection' => $aboutSection,
			'amenitySection' => $amenitySection,
			'amenityList' => $amenityList,

			'locationSection' => $locationSection,
			'videoSection' => $videoSection,
			'gallerySection' => $gallerySection,
			
		);

		return view('admin/lead/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'project')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'title' => 'required',
	            'slug' => 'required|unique:leads,slug',
				'status' => 'required|in:active,inactive',
				'builderLogo' => 'required|numeric',
				'footerImage' => 'required|numeric',

				'aboutStatus' => 'required|numeric|in:0,1',
				'aboutHeading' => 'required',
				'aboutDescription' => 'required',
				'aboutImage' => 'required|numeric',
				'aboutBrochure' => 'sometimes|nullable|numeric',
				'floorPlan' => 'sometimes|nullable|numeric',

				'amenityStatus' => 'required|numeric|in:0,1',
				'amenityHeading' => 'required',
				'amenityDescription' => 'sometimes|nullable',
				'amenities' => 'required|array|min:1',

				'locationStatus' => 'required|numeric|in:0,1',
				'locationHeading' => 'required',
				'locationMap' => 'required',

				'videoStatus' => 'required|numeric|in:0,1',
				'videoHeading' => 'required',
				'videoDescription' => 'sometimes|nullable',
				'video' => 'required',

				'galleryStatus' => 'required|numeric|in:0,1',
				'galleryImage.*' => 'sometimes|nullable|numeric',
	        ], [])->setAttributeNames([
	        	'builderLogo' => 'logo',
	        	'footerImage' => 'image',
	        	'aboutStatus' => 'status',
	        	'aboutHeading' => 'heading',
	        	'aboutDescription' => 'description',
	        	'aboutImage' => 'image',
	        	'aboutBrochure' => 'brochure',
	        	'floorPlan' => 'floor plan',
	        	'amenityStatus' => 'status',
	        	'amenityHeading' => 'heading',
	        	'amenityDescription' => 'description',
	        	'amenities' => 'amenity',
	        	'locationStatus' => 'status',
	        	'locationHeading' => 'heading',
	        	'locationMap' => 'map',
	        	'videoStatus' => 'status',
	        	'videoHeading' => 'heading',
	        	'videoDescription' => 'description',
	        	'galleryStatus' => 'status',
	        	'galleryImage' => 'image',
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

	            $this->status = array(
					'error' => true,
					'eType' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				);

	        } else {

	        	$about = [
	        		'status' => $request->post('aboutStatus'),
	        		'heading' => $request->post('aboutHeading'),
	        		'description' => $request->post('aboutDescription'),
	        		'image' => $request->post('aboutImage'),
	        		'brochure' => $request->post('aboutBrochure'),
	        		'floorPlan' => $request->post('floorPlan'),
	        	];

	        	$amenity = [
	        		'status' => $request->post('amenityStatus'),
	        		'heading' => $request->post('amenityHeading'),
	        		'description' => $request->post('amenityDescription'),
	        		'amenities' => $request->post('amenities'),
	        	];

	        	$location = [
	        		'status' => $request->post('locationStatus'),
	        		'heading' => $request->post('locationHeading'),
	        		'map' => $request->post('locationMap'),
	        	];

	        	$video = [
	        		'status' => $request->post('videoStatus'),
	        		'heading' => $request->post('videoHeading'),
	        		'description' => $request->post('videoDescription'),
	        		'video' => $request->post('video'),
	        	];

	        	$imagesData = [];
	        	$images = $request->post('galleryImage');

	        	for ($i=0; $i < count($images); $i++) { 
	        		$imagesData[$i] = ['image' => $images[$i],];
	        	}

	        	$gallery = [
	        		'status' => $request->post('galleryStatus'),
	        		'images' => $images,
	        	];

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'status' => $request->post('status'),
	        		'builderLogo' => $request->post('builderLogo'),
	        		'footerImage' => $request->post('footerImage'),

	        		'aboutSection' => json_encode($about),
	        		'amenitySection' => json_encode($amenity),
	        		'locationSection' => json_encode($location),
	        		'videoSection' => json_encode($video),
	        		'gallerySection' => json_encode($gallery),
	        		'displayOnHome' => false,
	        	];

	        	$isAdded = LeadModel::create($obj);

	        	if ($isAdded) {

    				$this->status = array(
						'error' => false,								
						'msg' => 'Lead has been added successfully.'
					);

    			} else {
    				$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong.'
					);
    			}

	        }

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function doUpdate(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'project')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);
			}

			$id = $request->post('id');

	        $validator = Validator::make($request->post(), [
	        	'id' => 'required|numeric',
	            'title' => 'required',
	            'slug' => 'required|unique:leads,slug,'.$id,
				'status' => 'required|in:active,inactive',
				'builderLogo' => 'required|numeric',
				'footerImage' => 'required|numeric',

				'aboutStatus' => 'required|numeric|in:0,1',
				'aboutHeading' => 'required',
				'aboutDescription' => 'required',
				'aboutImage' => 'required|numeric',
				'aboutBrochure' => 'sometimes|nullable|numeric',
				'floorPlan' => 'sometimes|nullable|numeric',

				'amenityStatus' => 'required|numeric|in:0,1',
				'amenityHeading' => 'required',
				'amenityDescription' => 'sometimes|nullable',
				'amenities' => 'required|array|min:1',

				'locationStatus' => 'required|numeric|in:0,1',
				'locationHeading' => 'required',
				'locationMap' => 'required',

				'videoStatus' => 'required|numeric|in:0,1',
				'videoHeading' => 'required',
				'videoDescription' => 'sometimes|nullable',
				'video' => 'required',

				'galleryStatus' => 'required|numeric|in:0,1',
				'galleryImage.*' => 'sometimes|nullable|numeric',
	        ], [])->setAttributeNames([
	        	'builderLogo' => 'logo',
	        	'footerImage' => 'image',
	        	'aboutStatus' => 'status',
	        	'aboutHeading' => 'heading',
	        	'aboutDescription' => 'description',
	        	'aboutImage' => 'image',
	        	'aboutBrochure' => 'brochure',
	        	'floorPlan' => 'floor plan',
	        	'amenityStatus' => 'status',
	        	'amenityHeading' => 'heading',
	        	'amenityDescription' => 'description',
	        	'amenities' => 'amenity',
	        	'locationStatus' => 'status',
	        	'locationHeading' => 'heading',
	        	'locationMap' => 'map',
	        	'videoStatus' => 'status',
	        	'videoHeading' => 'heading',
	        	'videoDescription' => 'description',
	        	'galleryStatus' => 'status',
	        	'galleryImage' => 'image',
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

	            $this->status = array(
					'error' => true,
					'eType' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				);

	        } else {

	        	$getLead = LeadModel::where(['id' => $id])->first();
	        	
	        	if (empty($getLead)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$about = [
	        		'status' => $request->post('aboutStatus'),
	        		'heading' => $request->post('aboutHeading'),
	        		'description' => $request->post('aboutDescription'),
	        		'image' => $request->post('aboutImage'),
	        		'brochure' => $request->post('aboutBrochure'),
	        		'floorPlan' => $request->post('floorPlan'),
	        	];

	        	$amenity = [
	        		'status' => $request->post('amenityStatus'),
	        		'heading' => $request->post('amenityHeading'),
	        		'description' => $request->post('amenityDescription'),
	        		'amenities' => $request->post('amenities'),
	        	];

	        	$location = [
	        		'status' => $request->post('locationStatus'),
	        		'heading' => $request->post('locationHeading'),
	        		'map' => $request->post('locationMap'),
	        	];

	        	$video = [
	        		'status' => $request->post('videoStatus'),
	        		'heading' => $request->post('videoHeading'),
	        		'description' => $request->post('videoDescription'),
	        		'video' => $request->post('video'),
	        	];

	        	$imagesData = [];
	        	$images = $request->post('galleryImage');

	        	for ($i=0; $i < count($images); $i++) { 
	        		$imagesData[$i] = ['image' => $images[$i],];
	        	}

	        	$gallery = [
	        		'status' => $request->post('galleryStatus'),
	        		'images' => $images,
	        	];

	        	$getLead->title = $request->post('title');
	        	$getLead->slug = Str::slug($request->post('slug'));
	        	$getLead->status = $request->post('status');
	        	$getLead->builderLogo = $request->post('builderLogo');
	        	$getLead->footerImage = $request->post('footerImage');
	        	$getLead->aboutSection = json_encode($about);
	        	$getLead->amenitySection = json_encode($amenity);
	        	$getLead->locationSection = json_encode($location);
	        	$getLead->videoSection = json_encode($video);
	        	$getLead->gallerySection = json_encode($gallery);
	        	$getLead->displayOnHome = false;
	        	$isUpdated = $getLead->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Lead has been updated successfully.'
					);

    			} else {

    				$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong.'
					);

    			}

	        }

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function doDelete(Request $request) {
		if ($request->ajax()) {

			if (!can('delete', 'lead')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'id' => 'required|numeric',
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

	            $this->status = array(
					'error' => true,
					'eType' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				);

	        } else {

	        	$id = $request->post('id');

	        	//check if data exist
	        	$getData = LeadModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = LeadModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Lead has been deleted successfully.'
						);
        			} else {
        				$this->status = array(
							'error' => true,
							'eType' => 'final',
							'msg' => 'Something went wrong.'
						);
        			}

	        	} else {
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);
	        	}
	        }

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function doBulkDelete(Request $request) {
		if ($request->ajax()) {

			//check permissions
			if (!can('delete', 'lead')){
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);
				return json_encode($this->status);
			}

			$validator = Validator::make($request->post(), [
	            'ids' => 'required|array',
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

	            $this->status = array(
					'error' => true,
					'eType' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				);

	        } else {

	        	$ids = $request->post('ids');

	        	//check if data exist
	        	$getData = LeadModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = LeadModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Lead has been deleted successfully.'
						);
        			} else {
        				$this->status = array(
							'error' => true,
							'eType' => 'final',
							'msg' => 'Something went wrong.'
						);
        			}

	        	} else {
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);
	        	}
	        }

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function getProductAmenities(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = AmenityModel::where('isActive', true)
	            	->where('title', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'title')
				    ->get()
				    ->map(function ($result) {
				        return [
				            'id' => $result->id,
				            'text' => $result->title
				        ];
				    });

				return response()->json([
				    'error' => false,
				    'results' => $getResult
				]);

	        } else {
	            return response()->json([
	                'error' => true,
	                'msg' => 'Search term is required'
	            ]);
	        }
	    } else {
	        return response()->json([
	            'error' => true,
	            'msg' => 'Something went wrong'
	        ]);
	    }
	}

}