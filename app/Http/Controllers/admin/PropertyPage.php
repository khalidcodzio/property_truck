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

use App\Models\PropertyPageModel;
use App\Models\ProductFeatureModel;
use App\Models\ProductBenefitModel;
use App\Models\ProductCertificationModel;
use App\Models\ProductFaqModel;
use App\Models\ProductVideoModel;
use App\Models\AmenityModel;
use App\Models\PropertyModel;

class PropertyPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'propertyPage')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Property Page',
			'pageTitle' => 'Property Page',
			'menu' => 'propertyPage',
		);

		return view('admin/propertyPage/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'propertyPage')){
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

		    $singleDelUrl = route('adminDeletePropertyPage');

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
		    $totalRecords = PropertyPageModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PropertyPageModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('propertyPages.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyPages.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyPages.status', 'like', '%' . $searchValue . '%');

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PropertyPageModel::select('propertyPages.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('propertyPages.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyPages.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyPages.status', 'like', '%' . $searchValue . '%');

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('propertyPages.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditPropertyPage', $id);
			        $viewUrl =route('propertyListingPage', $record->slug);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">
									
									<div class="menu-item">
										<a target="_blank" title="View" href="'.$viewUrl.'" class="menu-link px-3">
											<span class="menu-icon"><i class="ki-outline ki-eye fs-2"></i></span>
										</a>
									</div>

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

					if ($record->status == 'active') {
						$status = '<div class="badge badge-success">Active</div>';
					} else {
						$status = '<div class="badge badge-danger">Inactive</div>';
					}

					$banner = '<img style="width:100px" src="'.getImg($record->banner).'" />';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"banner" => $banner,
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

		if (!can('create', 'propertyPage')){
			return redirect(route('adminPropertyPage'));
		}

		$data = array(
			'title' => 'Property Page',
			'pageTitle' => 'Property Page',
			'menu' => 'propertyPage',
			'allowMedia' => true,
			'editor' => true,
		);

		return view('admin/propertyPage/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'propertyPage')){
			return redirect(route('adminPropertyPage'));
		}

		$getData = PropertyPageModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminPropertyPage'));
		}

		$propertyList = [];
		$selectedPropertyIds = json_decode($getData->properties) ?? [];

		if (!empty($selectedPropertyIds)) {
		    $propertyList = PropertyModel::whereIn('id', $selectedPropertyIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedPropertyIds) . ")")
		        ->get()
			    ->map(function ($result) {
			        return [
			            'id' => $result->id,
			            'title' => $result->title,
			            'propertyId' => $result->propertyId,
			        ];
			    });
		}

		$data = array(
			'title' => 'Property Page',
			'pageTitle' => 'Property Page',
			'menu' => 'propertyPage',
			'allowMedia' => true,
			'editor' => true,
			'propertyPage' => $getData,
			'banner' => getImgNew($getData->banner),
			'propertyList' => $propertyList,			
		);

		return view('admin/propertyPage/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'propertyPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'title' => 'required',
	            'slug' => 'required|unique:propertyPages,slug',
				'status' => 'required|in:active,inactive',
				'banner' => 'required|numeric',
				'properties' => 'required|array|min:1',
				'description' => 'sometimes|nullable',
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

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'description' => $request->post('description'),
	        		'banner' => $request->post('banner'),
	        		'status' => $request->post('status'),
	        		'properties' => json_encode($request->post('properties')),
	        	];

	        	$isAdded = PropertyPageModel::create($obj);

	        	if ($isAdded) {

    				$this->status = array(
						'error' => false,								
						'msg' => 'Property page has been added successfully.'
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

			if (!can('update', 'propertyPage')){
				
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
	            'slug' => 'required|unique:propertyPages,slug,'.$id,
				'status' => 'required|in:active,inactive',
				'banner' => 'required|numeric',
				'properties' => 'required|array|min:1',
				'description' => 'sometimes|nullable',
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

	        	$getProject = PropertyPageModel::where(['id' => $id])->first();
	        	
	        	if (empty($getProject)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getProject->title = $request->post('title');
	        	$getProject->slug = Str::slug($request->post('slug'));
	        	$getProject->description = $request->post('description');
	        	$getProject->banner = $request->post('banner');
	        	$getProject->properties = json_encode($request->post('properties'));
	        	$getProject->status = $request->post('status');
	        	$isUpdated = $getProject->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Project page has been updated successfully.'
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

			if (!can('delete', 'propertyPage')){
				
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
	        	$getData = PropertyPageModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = PropertyPageModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Property page has been deleted successfully.'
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
			if (!can('delete', 'project')){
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
	        	$getData = PropertyPageModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = PropertyPageModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Property Page has been deleted successfully.'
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

	public function getProperties(Request $request) {
		if ($request->ajax()) {

	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getResult = PropertyModel::where('status', 'active')
			    ->where('adminStatus', 'approved')
			    ->where(function ($query) use ($term) {
			        $query->where('title', 'LIKE', '%' . $term . '%')
			              ->orWhere('propertyId', 'LIKE', '%' . $term . '%');
			    })
			    ->select('id', 'title', 'propertyId')
			    ->limit(10)
			    ->get()
			    ->map(function ($result) {
			        return [
			            'id' => $result->id,
			            'title' => $result->title,
			            'propertyId' => $result->propertyId,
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