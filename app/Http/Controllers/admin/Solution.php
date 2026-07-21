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
use App\Models\SolutionSubCategoryModel;
use App\Models\AdminModel;

use App\Models\ProductFeatureModel;
use App\Models\ProductBenefitModel;
use App\Models\ProductCertificationModel;
use App\Models\ProductFaqModel;
use App\Models\ProductVideoModel;

class Solution extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'solution')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Product',
			'pageTitle' => 'Product',
			'menu' => 'solutions',
		);

		return view('admin/solution/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'solution')){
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

		    $singleDelUrl = route('adminDeleteSolution');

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
		    $totalRecords = SolutionModel::join('solution_category', 'solutions.category', '=', 'solution_category.id')
		    ->leftJoin('solution_subcategory', 'solutions.subcategory', '=', 'solution_subcategory.id')->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = SolutionModel::select('solutions.*', 'solution_category.title as categoryTitle', 'solution_subcategory.title as subCategoryTitle')
		    	->join('solution_category', 'solutions.category', '=', 'solution_category.id')
		    	->leftJoin('solution_subcategory', 'solutions.subcategory', '=', 'solution_subcategory.id')
		    	->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('solutions.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.shortDescription', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_subcategory.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('solutions.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('solutions.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = SolutionModel::select('solutions.*', 'solution_category.title as categoryTitle', 'solution_subcategory.title as subCategoryTitle')
		    ->join('solution_category', 'solutions.category', '=', 'solution_category.id')
		    ->leftJoin('solution_subcategory', 'solutions.subcategory', '=', 'solution_subcategory.id')
		    ->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('solutions.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solutions.shortDescription', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_category.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('solution_subcategory.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('solutions.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('solutions.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('solutions.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditSolution', $id);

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

					$thumbnailImg = '<img style="width:50px" src="'.getImg($record->thumbnail).'" />';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"thumbnail" => $thumbnailImg,
			          	"category" => $record->categoryTitle,
			          	"subcategory" => $record->subCategoryTitle ?? '-',
			          	"title" => $record->title,
			          	"status" => $status,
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

		if (!can('create', 'solution')){
			return redirect(route('adminSolution'));
		}

		$categoryList = SolutionCategoryModel::latest()->get();

		$data = array(
			'title' => 'Product',
			'pageTitle' => 'Product',
			'menu' => 'solutions',
			'allowMedia' => true,
			'editor' => true,
			'categoryList' => $categoryList
		);

		return view('admin/solution/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'solution')){
			return redirect(route('adminSolution'));
		}

		$getData = SolutionModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminSolution'));
		}

		$categoryList = SolutionCategoryModel::latest()->get();
		$subCategoryList = SolutionSubCategoryModel::latest()->where('isActive', true)->where('category_id', $getData->category)->get();

		$features = json_decode($getData->features);
		$selectedFeatureIds = json_decode($getData->features)->features ?? [];
		$featureList = [];

		if (!empty($selectedFeatureIds)) {
		    $featureList = ProductFeatureModel::whereIn('id', $selectedFeatureIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedFeatureIds) . ")")
		        ->get();
		}

		$benefits = json_decode($getData->benefits);
		$selectedBenefitIds = json_decode($getData->benefits)->benefits ?? [];
		$benefitList = [];

		if (!empty($selectedBenefitIds)) {
		    $benefitList = ProductBenefitModel::whereIn('id', $selectedBenefitIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedBenefitIds) . ")")
		        ->get();
		}

		$certifications = json_decode($getData->certifications);
		$selectedCertificationIds = json_decode($getData->certifications)->certifications ?? [];
		$certificationList = [];

		if (!empty($selectedCertificationIds)) {
		    $certificationList = ProductCertificationModel::whereIn('id', $selectedCertificationIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedCertificationIds) . ")")
		        ->get();
		}

		$faqs = json_decode($getData->faqs);
		$selectedFaqIds = json_decode($getData->faqs)->faqs ?? [];
		$faqList = [];

		if (!empty($selectedFaqIds)) {
		    $faqList = ProductFaqModel::whereIn('id', $selectedFaqIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedFaqIds) . ")")
		        ->get();
		}

		$videos = json_decode($getData->videos);
		$selectedVideoIds = json_decode($getData->videos)->videos ?? [];
		$videoList = [];

		if (!empty($selectedVideoIds)) {
		    $videoList = ProductVideoModel::whereIn('id', $selectedVideoIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedVideoIds) . ")")
		        ->get();
		}

		$data = array(
			'title' => 'Product',
			'pageTitle' => 'Product',
			'menu' => 'solutions',
			'allowMedia' => true,
			'editor' => true,
			'solution' => $getData,
			'thumbnailImg' => getImgNew($getData->thumbnail),

			'image1' => getImgNew($getData->image1),
			'image2' => getImgNew($getData->image2),
			'image3' => getImgNew($getData->image3),
			'image4' => getImgNew($getData->image4),

			'features' => $features,
			'featureList' => $featureList,

			'benefits' => $benefits,
			'benefitList' => $benefitList,

			'certifications' => $certifications,
			'certificationList' => $certificationList,

			'faqs' => $faqs,
			'faqList' => $faqList,

			'videos' => $videos,
			'videoList' => $videoList,			

			'categoryList' => $categoryList,
			'subCategoryList' => $subCategoryList,
			'metaData' => getMetaData('solution', $getData->id),
		);

		return view('admin/solution/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'solution')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'category' => 'required|numeric|exists:solution_category,id',
				'subCategory' => 'sometimes|nullable|numeric|exists:solution_subcategory,id',
	            'title' => 'required',
	            'slug' => 'required|unique:solutions,slug',
	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'status' => 'required|numeric|in:0,1',

	            'technicalSpecification' => 'sometimes|nullable',
	            'label' => 'sometimes|nullable',
	            'thickness' => 'sometimes|nullable',
	            'sku' => 'sometimes|nullable',
	            'standardSpecification' => 'sometimes|nullable',
	            'areaOfUsage' => 'sometimes|nullable',
	            'brochure' => 'sometimes|nullable',
	            'technicalDataSheet' => 'sometimes|nullable',
	            'thumbnailImg' => 'required|numeric',
	            'image1' => 'sometimes|nullable|numeric',
	            'image2' => 'sometimes|nullable|numeric',
	            'image3' => 'sometimes|nullable|numeric',
	            'image4' => 'sometimes|nullable|numeric',

	            'featureStatus' => 'required|numeric|in:0,1',
	            'featureHeading' => 'required',
	            'features' => 'sometimes|nullable|array|min:1',

	            'benefitStatus' => 'required|numeric|in:0,1',
	            'benefitHeading' => 'required',
	            'benefits' => 'sometimes|nullable|array|min:1',

	            'certificationStatus' => 'required|numeric|in:0,1',
	            'certificationHeading' => 'required',
	            'certifications' => 'sometimes|nullable|array|min:1',

	            'faqStatus' => 'required|numeric|in:0,1',
	            'faqHeading' => 'required',
	            'faqs' => 'sometimes|nullable|array|min:1',

	            'videoStatus' => 'required|numeric|in:0,1',
	            'videoHeading' => 'required',
	            'video' => 'sometimes|nullable|array|min:1',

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

	        	$features = [
	        		'status' => $request->post('featureStatus'),
	        		'heading' => $request->post('featureHeading'),
	        		'features' => $request->post('features'),
	        	];

	        	$benefits = [
	        		'status' => $request->post('benefitStatus'),
	        		'heading' => $request->post('benefitHeading'),
	        		'benefits' => $request->post('benefits'),
	        	];

	        	$faqs = [
	        		'status' => $request->post('faqStatus'),
	        		'heading' => $request->post('faqHeading'),
	        		'faqs' => $request->post('faqs'),
	        	];

	        	$videos = [
	        		'status' => $request->post('videoStatus'),
	        		'heading' => $request->post('videoHeading'),
	        		'videos' => $request->post('video'),
	        	];

	        	$certifications = [
	        		'status' => $request->post('certificationStatus'),
	        		'heading' => $request->post('certificationHeading'),
	        		'certifications' => $request->post('certifications'),
	        	];

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'category' => $request->post('category'),
	        		'subcategory' => $request->post('subCategory'),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'shortDescription' => $request->post('shortDescription'),
	        		'description' => $request->post('description'),

	        		'technicalSpecification' => $request->post('technicalSpecification'),
	        		'label' => $request->post('label'),
	        		'thickness' => $request->post('thickness'),
	        		'sku' => $request->post('sku'),
	        		'standardSpecification' => $request->post('standardSpecification'),
	        		'areaOfUsage' => $request->post('areaOfUsage'),
	        		'brochure' => $request->post('brochure'),
	        		'technicalDataSheet' => $request->post('technicalDataSheet'),

	        		'thumbnail' => $request->post('thumbnailImg'),
	        		'image1' => $request->post('image1'),
	        		'image2' => $request->post('image2'),
	        		'image3' => $request->post('image3'),
	        		'image4' => $request->post('image4'),

	        		'features' => json_encode($features),
	        		'benefits' => json_encode($benefits),
	        		'certifications' => json_encode($certifications),
	        		'faqs' => json_encode($faqs),
	        		'videos' => json_encode($videos),

	        		'isActive' => $request->post('status'),
	        	];

	        	$isAdded = SolutionModel::create($obj);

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
						'msg' => 'Product has been added successfully.'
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

			if (!can('update', 'solution')){
				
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
	        	'category' => 'required|numeric|exists:solution_category,id',
	        	'subCategory' => 'sometimes|nullable|numeric|exists:solution_subcategory,id',
	            'title' => 'required',
	            'slug' => 'required|unique:solutions,slug,'.$id,
	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'status' => 'required|numeric|in:0,1',

	            'technicalSpecification' => 'sometimes|nullable',
	            'label' => 'sometimes|nullable',
	            'thickness' => 'sometimes|nullable',
	            'sku' => 'sometimes|nullable',
	            'standardSpecification' => 'sometimes|nullable',
	            'areaOfUsage' => 'sometimes|nullable',
	            'brochure' => 'sometimes|nullable',
	            'technicalDataSheet' => 'sometimes|nullable',
	            'thumbnailImg' => 'required|numeric',
	            'image1' => 'sometimes|nullable|numeric',
	            'image2' => 'sometimes|nullable|numeric',
	            'image3' => 'sometimes|nullable|numeric',
	            'image4' => 'sometimes|nullable|numeric',

	            'featureStatus' => 'required|numeric|in:0,1',
	            'featureHeading' => 'required',
	            'features' => 'sometimes|nullable|array|min:1',

	            'benefitStatus' => 'required|numeric|in:0,1',
	            'benefitHeading' => 'required',
	            'benefits' => 'sometimes|nullable|array|min:1',

	            'certificationStatus' => 'required|numeric|in:0,1',
	            'certificationHeading' => 'required',
	            'certifications' => 'sometimes|nullable|array|min:1',

	            'faqStatus' => 'required|numeric|in:0,1',
	            'faqHeading' => 'required',
	            'faqs' => 'sometimes|nullable|array|min:1',

	            'videoStatus' => 'required|numeric|in:0,1',
	            'videoHeading' => 'required',
	            'video' => 'sometimes|nullable|array|min:1',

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

	        	$getSolution = SolutionModel::where(['id' => $id])->first();
	        	
	        	if (empty($getSolution)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$features = [
	        		'status' => $request->post('featureStatus'),
	        		'heading' => $request->post('featureHeading'),
	        		'features' => $request->post('features'),
	        	];

	        	$benefits = [
	        		'status' => $request->post('benefitStatus'),
	        		'heading' => $request->post('benefitHeading'),
	        		'benefits' => $request->post('benefits'),
	        	];

	        	$faqs = [
	        		'status' => $request->post('faqStatus'),
	        		'heading' => $request->post('faqHeading'),
	        		'faqs' => $request->post('faqs'),
	        	];

	        	$videos = [
	        		'status' => $request->post('videoStatus'),
	        		'heading' => $request->post('videoHeading'),
	        		'videos' => $request->post('video'),
	        	];

	        	$certifications = [
	        		'status' => $request->post('certificationStatus'),
	        		'heading' => $request->post('certificationHeading'),
	        		'certifications' => $request->post('certifications'),
	        	];

	        	$getSolution->title = $request->post('title');
	        	$getSolution->category = $request->post('category');
	        	$getSolution->subcategory = $request->post('subCategory');
	        	$getSolution->slug = Str::slug($request->post('slug'));
	        	$getSolution->shortDescription = $request->post('shortDescription');
	        	$getSolution->description = $request->post('description');
	        	$getSolution->isActive = $request->post('status');

	        	$getSolution->technicalSpecification = $request->post('technicalSpecification');
	        	$getSolution->label = $request->post('label');
	        	$getSolution->thickness = $request->post('thickness');
	        	$getSolution->sku = $request->post('sku');
	        	$getSolution->standardSpecification = $request->post('standardSpecification');
	        	$getSolution->areaOfUsage = $request->post('areaOfUsage');
	        	$getSolution->brochure = $request->post('brochure');
	        	$getSolution->technicalDataSheet = $request->post('technicalDataSheet');

	        	$getSolution->thumbnail = $request->post('thumbnailImg');
	        	$getSolution->image1 = $request->post('image1');
	        	$getSolution->image2 = $request->post('image2');
	        	$getSolution->image3 = $request->post('image3');
	        	$getSolution->image4 = $request->post('image4');

	        	$getSolution->features = json_encode($features);
        		$getSolution->benefits = json_encode($benefits);
        		$getSolution->certifications = json_encode($certifications);
        		$getSolution->faqs = json_encode($faqs);
        		$getSolution->videos = json_encode($videos);

	        	$isUpdated = $getSolution->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $getSolution->id,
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
						'msg' => 'Product has been updated successfully.'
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

			if (!can('delete', 'solution')){
				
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
	        	$getData = SolutionModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('solution', $id);

	        		//Delete Product
	        		$isDeleted = SolutionModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Solution has been deleted successfully.'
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
			if (!can('delete', 'solution')){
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
	        	$getData = SolutionModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('solution', $ids);

	        		$isDeleted = SolutionModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Solution has been deleted successfully.'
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

	public function getSubCategory(Request $request) {
		$category = $request->post('category');
		$subCategoryOptions = '<option value="">Select Sub Category</option>';

		$subCategoryList = SolutionSubCategoryModel::latest()->where('isActive', true)->where('category_id', $category)->get();

		if (!empty($subCategoryList)) {
			foreach ($subCategoryList as $subCat) {
				$subCategoryOptions .= '<option value="'.$subCat->id.'">'.$subCat->title.'</option>'; 
			}
		}

		$status = array(
			'error' => false,
			'subCategoryOptions' => $subCategoryOptions
		);

		return json_encode($status);
	}

	public function getProductFeatures(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProductFeatureModel::where('isActive', true)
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

	public function getProductBenefits(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProductBenefitModel::where('isActive', true)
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

	public function getProductCertification(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProductCertificationModel::where('isActive', true)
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

	public function getProductFaq(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProductFaqModel::where('isActive', true)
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

	public function getProductVideo(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = ProductVideoModel::where('isActive', true)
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