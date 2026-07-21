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

use App\Models\SolutionModel;
use App\Models\SolutionCategoryModel;
use App\Models\ProjectModel;
use App\Models\TestimonialModel;
use App\Models\ClientModel;
use App\Models\AdvantageModel;
use App\Models\AdminModel;

class SolutionCategory extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'solutionCategory')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Solution Category',
			'pageTitle' => 'Solution Category',
			'menu' => 'solution-category',
		);

		return view('admin/solutionCategory/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'solutionCategory')){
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

		    $singleDelUrl = route('adminDeleteSolutionCategory');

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
		    $totalRecords = SolutionCategoryModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = SolutionCategoryModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('solution_category.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.shortDescription', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('solution_category.isActive', 'like', '%1%');
			        	$query->orWhere('solution_category.homepage', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('solution_category.isActive', 'like', '%0%');
			        	$query->orWhere('solution_category.homepage', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = SolutionCategoryModel::skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('solution_category.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.shortDescription', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('solution_category.isActive', 'like', '%1%');
			        	$query->orWhere('solution_category.homepage', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('solution_category.isActive', 'like', '%0%');
			        	$query->orWhere('solution_category.homepage', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('solution_category.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditSolutionCategory', $id);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">
									
									<div class="menu-item">
										<a title="Edit" href="'.$editUrl.'" class="menu-link px-3">
											<span class="menu-icon"><i class="ki-outline ki-pencil fs-2"></i></span>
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

					if ($record->isActive) {
						$status = '<div class="badge badge-success">Active</div>';
					} else {
						$status = '<div class="badge badge-danger">Inactive</div>';
					}

					if ($record->homepage) {
						$homepage = '<div class="badge badge-success">Yes</div>';
					} else {
						$homepage = '<div class="badge badge-danger">No</div>';
					}

					$thumbnailImg = '<img style="width:50px" src="'.getImg($record->thumbnail).'" />';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"thumbnail" => $thumbnailImg,
			          	"title" => $record->title,
			          	"status" => $status,
			          	"homepage" => $homepage,
			          	"displayOrder" => $record->displayOrder,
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

	public function add(Request $request) {

		if (!can('create', 'solutionCategory')){
			return redirect(route('adminSolutionCategory'));
		}

		$projects = ProjectModel::where('isActive', true)->latest()->get();
		$testimonials = TestimonialModel::where('isActive', true)->latest()->get();
		$clients = ClientModel::where('isActive', true)->latest()->get();
		$advantages = AdvantageModel::where('isActive', true)->latest()->get();

		$data = array(
			'title' => 'Solution Category',
			'pageTitle' => 'Solution Category',
			'menu' => 'solution-category',
			'allowMedia' => true,
			'editor' => true,
			'projects' => [],
			'testimonials' => [],
			'clients' => [],
			'advantages' => [],
		);

		return view('admin/solutionCategory/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'solutionCategory')){
			return redirect(route('adminSolutionCategory'));
		}

		$getData = SolutionCategoryModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminSolutionCategory'));
		}

		$selectedClientIds = json_decode($getData->clients)->clients ?? [];
		$selectedAdvantageIds = json_decode($getData->advantage)->advantages ?? [];
		$selectedProjectIds = json_decode($getData->projects)->projects ?? [];
		$selectedTestimonialIds = json_decode($getData->testimonials)->testimonials ?? [];

		if (!empty($selectedClientIds)) {
		    $clients = ClientModel::whereIn('id', $selectedClientIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedClientIds) . ")")
		        ->get();
		} else {
		    $clients = [];
		}

		$advantages = !empty($selectedAdvantageIds) ? 
		    AdvantageModel::whereIn('id', $selectedAdvantageIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedAdvantageIds) . ")")
		        ->get() : [];

		$projects = !empty($selectedProjectIds) ? 
		    ProjectModel::whereIn('id', $selectedProjectIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedProjectIds) . ")")
		        ->get() : [];

		$testimonials = !empty($selectedTestimonialIds) ? 
		    TestimonialModel::whereIn('id', $selectedTestimonialIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedTestimonialIds) . ")")
		        ->get() : [];

		// $projects = ProjectModel::where('isActive', true)->latest()->get();
		// $testimonials = TestimonialModel::where('isActive', true)->latest()->get();
		// $clients = ClientModel::where('isActive', true)->latest()->get();
		// $advantages = AdvantageModel::where('isActive', true)->latest()->get();

		$data = array(
			'title' => 'Solution Category',
			'pageTitle' => 'Solution Category',
			'menu' => 'solution-category',
			'allowMedia' => true,
			'editor' => true,
			'category' => $getData,
			'thumbnailImg' => getImg($getData->thumbnail),
			'bannerImage' => getImg($getData->bannerImage),
			'homepageImage' => getImg($getData->homepageImage),
			'promise' => json_decode($getData->promise),
			'advantage' => json_decode($getData->advantage),
			'projects' => json_decode($getData->projects),
			'testimonials' => json_decode($getData->testimonials),
			'clients' => json_decode($getData->clients),

			'projectList' => $projects,
			'testimonialList' => $testimonials,
			'clientList' => $clients,
			'advantageList' => $advantages,

			'metaData' => getMetaData('solutionCategory', $getData->id),
		);

		return view('admin/solutionCategory/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'solutionCategory')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'title' => 'required',
	            'slug' => 'required|unique:solution_category,slug',

	            'externalLink' => 'sometimes|nullable',
	            'displayOrder' => 'required|numeric|min:1',

	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',

	            'status' => 'required|numeric|in:0,1',
	            'homepage' => 'required|numeric|in:0,1',
	            'homepageImage' => 'required|numeric',
	            'thumbnailImg' => 'required|numeric',
	            'bannerImage' => 'required|numeric',

	            //promise
	            'promiseStatus' => 'required|numeric|in:0,1',
	            'promiseHeading' => 'required',
	            'promiseDescription' => 'required',
	            'promiseVideo' => 'required',

	            //advantage
	            'advantageStatus' => 'required|numeric|in:0,1',
	            'advantageHeading' => 'required',
	            'advantages' => 'required|array|min:1',

	            //projects
	            'projectStatus' => 'required|numeric|in:0,1',
	            'projectHeading' => 'required',
	            'projects' => 'required|array|min:1',

	            //testimonials
	            'testimonialStatus' => 'required|numeric|in:0,1',
	            'testimonialHeading' => 'required',
	            'testimonials' => 'required|array|min:1',

	            //clients
	            'clientStatus' => 'required|numeric|in:0,1',
	            'clientHeading' => 'required',
	            'clients' => 'required|array|min:1',

	            //meta title
	            'module' => 'required',
	        	'contentId' => 'sometimes|nullable|numeric',
	        	'metaRobots' => 'sometimes|nullable',
	        	'metaTitle' => 'required',
	        	'metaDescription' => 'sometimes|nullable',
	        	'canonicalUrl' => 'sometimes|nullable',
	        	'ogTitle' => 'sometimes|nullable',
	        	'ogDescription' => 'sometimes|nullable',
	        	'ogUrl' => 'sometimes|nullable',
	        	'twitterTitle' => 'sometimes|nullable',
	        	'twitterDescription' => 'sometimes|nullable',
	        	'schemaData' => 'sometimes|nullable',
	        	'ogImage' => 'sometimes|nullable|numeric',
	        	'twitterImage' => 'sometimes|nullable|numeric',

	        ])->setAttributeNames([
			    'homepageImage' => 'homepage image',
			    'thumbnailImg' => 'mobile image',
			    'bannerImage' => 'banner image',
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

	        	$promise = [
	        		'status' => $request->post('promiseStatus'),
	        		'heading' => $request->post('promiseHeading'),
	        		'description' => $request->post('promiseDescription'),
	        		'video' => $request->post('promiseVideo'),
	        	];

	        	$advantage = [
	        		'status' => $request->post('advantageStatus'),
	        		'heading' => $request->post('advantageHeading'),
	        		'advantages' => $request->post('advantages'),
	        	];

	        	$projects = [
	        		'status' => $request->post('projectStatus'),
	        		'heading' => $request->post('projectHeading'),
	        		'projects' => $request->post('projects'),
	        	];

	        	$testimonials = [
	        		'status' => $request->post('testimonialStatus'),
	        		'heading' => $request->post('testimonialHeading'),
	        		'testimonials' => $request->post('testimonials'),
	        	];

	        	$clients = [
	        		'status' => $request->post('clientStatus'),
	        		'heading' => $request->post('clientHeading'),
	        		'clients' => $request->post('clients'),
	        	];

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),

	        		'externalLink' => $request->post('externalLink'),
	        		'displayOrder' => $request->post('displayOrder'),

	        		'shortDescription' => $request->post('shortDescription'),
	        		'description' => $request->post('description'),
	        		'thumbnail' => $request->post('thumbnailImg'),
	        		'isActive' => $request->post('status'),
	        		'homepage' => $request->post('homepage'),
	        		'bannerImage' => $request->post('bannerImage'),
	        		'homepageImage' => $request->post('homepageImage'),
	        		'promise' => json_encode($promise),
	        		'advantage' => json_encode($advantage),
	        		'projects' => json_encode($projects),
	        		'testimonials' => json_encode($testimonials),
	        		'clients' => json_encode($clients),
	        	];

	        	$isAdded = SolutionCategoryModel::create($obj);

	        	if ($isAdded) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $isAdded->id,
					    'metaRobots' => $request->post('metaRobots'),
					    'metaTitle' => $request->post('metaTitle'),
					    'metaDescription' => $request->post('metaDescription'),
					    'canonicalUrl' => $request->post('canonicalUrl'),
					    'ogTitle' => $request->post('ogTitle'),
					    'ogDescription' => $request->post('ogDescription'),
					    'ogUrl' => $request->post('ogUrl'),
					    'twitterTitle' => $request->post('twitterTitle'),
					    'twitterDescription' => $request->post('twitterDescription'),
					    'schemaData' => $request->post('schemaData'),
					    'ogImage' => $request->post('ogImage'),
					    'twitterImage' => $request->post('twitterImage'),
					];

				    $isUpdated = updateMetaData($data);

    				$this->status = array(
						'error' => false,								
						'msg' => 'The category has been added successfully.'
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

			if (!can('update', 'solutionCategory')){
				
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
	            'slug' => 'required|unique:solution_category,slug,'.$id,

	            'externalLink' => 'sometimes|nullable',
	            'displayOrder' => 'required|numeric|min:1',

	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            
	            'status' => 'required|numeric|in:0,1',
	            'homepage' => 'required|numeric|in:0,1',
	            'thumbnailImg' => 'required|numeric',
	            'homepageImage' => 'required|numeric',
	            'bannerImage' => 'required|numeric',

	            //promise
	            'promiseStatus' => 'required|numeric|in:0,1',
	            'promiseHeading' => 'required',
	            'promiseDescription' => 'required',
	            'promiseVideo' => 'required',

	            //advantage
	            'advantageStatus' => 'required|numeric|in:0,1',
	            'advantageHeading' => 'required',
	            'advantages' => 'required|array|min:1',

	            //projects
	            'projectStatus' => 'required|numeric|in:0,1',
	            'projectHeading' => 'required',
	            'projects' => 'required|array|min:1',

	            //testimonials
	            'testimonialStatus' => 'required|numeric|in:0,1',
	            'testimonialHeading' => 'required',
	            'testimonials' => 'required|array|min:1',

	            //clients
	            'clientStatus' => 'required|numeric|in:0,1',
	            'clientHeading' => 'required',
	            'clients' => 'required|array|min:1',

	            //meta data
	            'module' => 'required',
	        	'contentId' => 'required|numeric',
	        	'metaRobots' => 'sometimes|nullable',
	        	'metaTitle' => 'required',
	        	'metaDescription' => 'sometimes|nullable',
	        	'canonicalUrl' => 'sometimes|nullable',
	        	'ogTitle' => 'sometimes|nullable',
	        	'ogDescription' => 'sometimes|nullable',
	        	'ogUrl' => 'sometimes|nullable',
	        	'twitterTitle' => 'sometimes|nullable',
	        	'twitterDescription' => 'sometimes|nullable',
	        	'schemaData' => 'sometimes|nullable',
	        	'ogImage' => 'sometimes|nullable|numeric',
	        	'twitterImage' => 'sometimes|nullable|numeric',

	        ])->setAttributeNames([
			    'homepageImage' => 'homepage image',
			    'thumbnailImg' => 'mobile image',
			    'bannerImage' => 'banner image',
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

	        	$getCategory = SolutionCategoryModel::where(['id' => $id])->first();
	        	
	        	if (empty($getCategory)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$promise = [
	        		'status' => $request->post('promiseStatus'),
	        		'heading' => $request->post('promiseHeading'),
	        		'description' => $request->post('promiseDescription'),
	        		'video' => $request->post('promiseVideo'),
	        	];

	        	$advantage = [
	        		'status' => $request->post('advantageStatus'),
	        		'heading' => $request->post('advantageHeading'),
	        		'advantages' => $request->post('advantages'),
	        	];

	        	$projects = [
	        		'status' => $request->post('projectStatus'),
	        		'heading' => $request->post('projectHeading'),
	        		'projects' => $request->post('projects'),
	        	];

	        	$testimonials = [
	        		'status' => $request->post('testimonialStatus'),
	        		'heading' => $request->post('testimonialHeading'),
	        		'testimonials' => $request->post('testimonials'),
	        	];

	        	$clients = [
	        		'status' => $request->post('clientStatus'),
	        		'heading' => $request->post('clientHeading'),
	        		'clients' => $request->post('clients'),
	        	];

	        	$getCategory->title = $request->post('title');
	        	$getCategory->slug = Str::slug($request->post('slug'));

	        	$getCategory->externalLink = $request->post('externalLink');
	        	$getCategory->displayOrder = $request->post('displayOrder');

	        	$getCategory->shortDescription = $request->post('shortDescription');
	        	$getCategory->description = $request->post('description');
	        	$getCategory->isActive = $request->post('status');
	        	$getCategory->homepage = $request->post('homepage');
	        	$getCategory->thumbnail = $request->post('thumbnailImg');
	        	$getCategory->bannerImage = $request->post('bannerImage');
	        	$getCategory->homepageImage = $request->post('homepageImage');
	        	$getCategory->promise = json_encode($promise);
	        	$getCategory->advantage = json_encode($advantage);
	        	$getCategory->projects = json_encode($projects);
	        	$getCategory->testimonials = json_encode($testimonials);
	        	$getCategory->clients = json_encode($clients);
	        	$isUpdated = $getCategory->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $getCategory->id,
					    'metaRobots' => $request->post('metaRobots'),
					    'metaTitle' => $request->post('metaTitle'),
					    'metaDescription' => $request->post('metaDescription'),
					    'canonicalUrl' => $request->post('canonicalUrl'),
					    'ogTitle' => $request->post('ogTitle'),
					    'ogDescription' => $request->post('ogDescription'),
					    'ogUrl' => $request->post('ogUrl'),
					    'twitterTitle' => $request->post('twitterTitle'),
					    'twitterDescription' => $request->post('twitterDescription'),
					    'schemaData' => $request->post('schemaData'),
					    'ogImage' => $request->post('ogImage'),
					    'twitterImage' => $request->post('twitterImage'),
					];

				    $isUpdated = updateMetaData($data);
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'The category has been updated successfully.'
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

			if (!can('delete', 'solutionCategory')){
				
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
	        	$getData = SolutionCategoryModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('solutionCategory', $id);

	        		//Delete Product
	        		$isDeleted = SolutionCategoryModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Category has been deleted successfully.'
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
			if (!can('delete', 'solutionCategory')){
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
	        	$getData = SolutionCategoryModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = SolutionCategoryModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {

	        			deleteMetaData('solutionCategory', $ids);

        				$this->status = array(
							'error' => false,								
							'msg' => 'Category has been deleted successfully.'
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

	public function getSolutionTestimonial(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = TestimonialModel::where('isActive', true)
	            	->where('name', 'LIKE', '%' . $term . '%')
				    ->orWhere('designation', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'name', 'type')
				    ->get()
				    ->map(function ($result) {
				        return [
				            'id' => $result->id,
				            'text' => "{$result->name} ({$result->type})"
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

	public function getSolutionAdvantage(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = AdvantageModel::where('isActive', true)
	            	->where('title', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'title')
				    ->get()
				    ->map(function ($result) {
				        return [
				            'id' => $result->id,
				            'text' => "{$result->title}"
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

	public function getSolutionProject(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProjectModel::where('isActive', true)
	            	->where('title', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'title')
				    ->get()
				    ->map(function ($result) {
				        return [
				            'id' => $result->id,
				            'text' => "{$result->title}"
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

	public function getSolutionClient(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ClientModel::where('isActive', true)
	            	->where('title', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'title')
				    ->get()
				    ->map(function ($result) {
				        return [
				            'id' => $result->id,
				            'text' => "{$result->title}"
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