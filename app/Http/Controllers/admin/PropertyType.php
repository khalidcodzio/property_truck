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

use App\Models\PropertyTypeModel;
use App\Models\PropertyCategoryModel;
use App\Models\AdminModel;

class PropertyType extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'propertyType')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Property Type',
			'pageTitle' => 'Property Type',
			'menu' => 'propertyType',
		);

		return view('admin/propertyType/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'propertyType')){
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

		    $singleDelUrl = route('adminDeletePropertyType');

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
		    $totalRecords = PropertyTypeModel::join('propertyCategory', 'propertyType.propertyCategory', '=', 'propertyCategory.id')->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PropertyTypeModel::join('propertyCategory', 'propertyType.propertyCategory', '=', 'propertyCategory.id')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('propertyType.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyType.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyType.listingType', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('propertyType.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('propertyType.status', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PropertyTypeModel::join('propertyCategory', 'propertyType.propertyCategory', '=', 'propertyCategory.id')->select('propertyType.*', 'propertyCategory.name as propertyCategoryName')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('propertyType.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyType.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyType.listingType', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('propertyType.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('propertyType.status', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('propertyType.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditPropertyType', $id);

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

					$image = '<img style="width:150px" src='.getImg($record->image).' alt="'.$record->title.'" >';

					if ($record->status) {
						$status = '<div class="badge badge-success">Active</div>';
					} else {
						$status = '<div class="badge badge-danger">Inactive</div>';
					}

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			          	"listingType" => ucwords($record->listingType),
			          	"propertyCategory" => $record->propertyCategoryName,
			          	"name" => $record->name,
			          	"slug" => $record->slug,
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

		if (!can('create', 'propertyType')){
			return redirect(route('adminPropertyType'));
		}

		$data = array(
			'title' => 'Property Type',
			'pageTitle' => 'Property Type',
			'menu' => 'propertyType',
			'allowMedia' => false,
			'editor' => false,
		);

		return view('admin/propertyType/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'propertyType')){
			return redirect(route('adminPropertyType'));
		}

		$getData = PropertyTypeModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminPropertyType'));
		}

		$getPropertyCategory = PropertyCategoryModel::where(['listingType' => $getData->listingType, 'status' => 1])->get();

		$data = array(
			'title' => 'Property Type',
			'pageTitle' => 'Property Type',
			'menu' => 'propertyType',
			'allowMedia' => false,
			'editor' => false,
			'propertyType' => $getData,
			'propertyCategoryList' => $getPropertyCategory,
		);

		return view('admin/propertyType/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'propertyType')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'listingType' => 'required|in:sale,rent',
				'propertyCategory' => 'required',
	            'name' => 'required',
	            'slug' => 'required',
	            //'slug' => 'required|unique:propertyType,slug',
	            'status' => 'required|numeric|in:0,1',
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

	        	$listingType = $request->post('listingType');
	        	$propertyCategory = $request->post('propertyCategory');

	        	//check if exist
	        	$isExist = PropertyCategoryModel::where(['listingType' => $listingType, 'id' => $propertyCategory])->exists();

	        	if (!$isExist) {
	        		return response()->json([
	        			'error' => true,
						'eType' => 'final',
						'msg' => 'The property category is not matched'
	        		]);
	        	}

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'listingType' => $listingType,
	        		'propertyCategory' => $propertyCategory,
	        		'name' => $request->post('name'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'status' => $request->post('status'),
	        	];

	        	$isAdded = PropertyTypeModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'The property type has been added successfully.'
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

			if (!can('update', 'propertyType')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);
			}

			$id = $request->post('id');

	        $validator = Validator::make($request->post(), [
	        	'listingType' => 'required|in:sale,rent',
				'propertyCategory' => 'required',
	        	'id' => 'required|numeric',
	            'name' => 'required',
	            // 'slug' => 'required|unique:propertyType,slug,'.$id,
	            'slug' => 'required',
	            'status' => 'required|numeric|in:0,1',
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

	        	$getPropertyType = PropertyTypeModel::where(['id' => $id])->first();
	        	
	        	if (empty($getPropertyType)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$listingType = $request->post('listingType');
	        	$propertyCategory = $request->post('propertyCategory');

	        	//check if exist
	        	$isExist = PropertyCategoryModel::where(['listingType' => $listingType, 'id' => $propertyCategory])->exists();

	        	if (!$isExist) {
	        		return response()->json([
	        			'error' => true,
						'eType' => 'final',
						'msg' => 'The property category is not matched'
	        		]);
	        	}

	        	$getPropertyType->listingType = $listingType;
	        	$getPropertyType->propertyCategory = $propertyCategory;
	        	$getPropertyType->name = $request->post('name');
	        	$getPropertyType->slug = $request->post('slug');
	        	$getPropertyType->status = $request->post('status');
	        	$isUpdated = $getPropertyType->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Property Type has been updated successfully.'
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

			if (!can('delete', 'propertyType')){
				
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
	        	$getData = PropertyTypeModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {
	        			
	        		//Delete Product
	        		$isDeleted = PropertyTypeModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The property type has been deleted successfully.'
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
			if (!can('delete', 'propertyType')){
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
	        	$getData = PropertyTypeModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = PropertyTypeModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The property type has been deleted successfully.'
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

	public function getPropertyCategory(Request $request) {
		if ($request->ajax()) {

			$listingType = $request->post('listingType');

        	//check if data exist
        	$propertyCategoryList = PropertyCategoryModel::where(['listingType' => $listingType, 'status' => 1])->get();	             	
        	
        	$propertyCategoryOptions = '<option value="">Select Property Category</option>';

			if (!empty($propertyCategoryList)) {
				foreach ($propertyCategoryList as $propertyCat) {
					$propertyCategoryOptions .= '<option value="'.$propertyCat->id.'">'.$propertyCat->name.'</option>'; 
				}
			}

			$status = array(
				'error' => false,
				'propertyCategoryOptions' => $propertyCategoryOptions
			);

			return json_encode($status);

		} else {
			$this->status = array(
				'error' => true,
				'eType' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

}