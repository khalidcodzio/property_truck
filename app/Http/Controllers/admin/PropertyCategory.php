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

use App\Models\PropertyCategoryModel;
use App\Models\PropertyTypeModel;
use App\Models\AdminModel;

class PropertyCategory extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'propertyCategory')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Property Category',
			'pageTitle' => 'Property Category',
			'menu' => 'propertyCategory',
		);

		return view('admin/propertyCategory/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'propertyCategory')){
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

		    $singleDelUrl = route('adminDeletePropertyCategory');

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
		    $totalRecords = PropertyCategoryModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PropertyCategoryModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.listingType', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('propertyCategory.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('propertyCategory.status', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PropertyCategoryModel::select('propertyCategory.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        ->orWhere('propertyCategory.listingType', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('propertyCategory.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('propertyCategory.status', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('propertyCategory.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditPropertyCategory', $id);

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
			          	"name" => $record->name,
			          	// "slug" => $record->slug,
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

		if (!can('create', 'propertyCategory')){
			return redirect(route('adminPropertyCategory'));
		}

		$data = array(
			'title' => 'Property Category',
			'pageTitle' => 'Property Category',
			'menu' => 'propertyCategory',
			'allowMedia' => false,
			'editor' => false,
		);

		return view('admin/propertyCategory/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'propertyCategory')){
			return redirect(route('adminPropertyCategory'));
		}

		$getData = PropertyCategoryModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminPropertyCategory'));
		}

		$data = array(
			'title' => 'Property Category',
			'pageTitle' => 'Property Category',
			'menu' => 'propertyCategory',
			'allowMedia' => false,
			'editor' => false,
			'propertyCategory' => $getData,
		);

		return view('admin/propertyCategory/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'propertyCategory')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'listingType' => 'required|in:sale,rent',
	            'name' => 'required',
	            // 'slug' => 'required|unique:propertyCategory,slug',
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
	        	$name = $request->post('name');

	        	//check if the name is already exist
	        	$isExist = PropertyCategoryModel::where(['listingType' => $listingType, 'name' => $name])->exists();

	        	if ($isExist) {
	        		return response()->json([
	        			'error' => true,
						'eType' => 'final',
						'msg' => 'The name is already used in '.$listingType
	        		]);
	        	}

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'listingType' => $listingType,
	        		'name' => $name,
	        		// 'slug' => Str::slug($request->post('slug')),
	        		'slug' => Str::slug($request->post('name')),
	        		'status' => $request->post('status'),
	        	];

	        	$isAdded = PropertyCategoryModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'The property category has been added successfully.'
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

			if (!can('update', 'propertyCategory')){
				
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
	        	'listingType' => 'required|in:sale,rent',
	            'name' => 'required',
	            // 'slug' => 'required|unique:propertyCategory,slug,'.$id,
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

	        	$getPropertyCategory = PropertyCategoryModel::where(['id' => $id])->first();
	        	
	        	if (empty($getPropertyCategory)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$listingType = $request->post('listingType');
	        	$name = $request->post('name');

	        	//check if the name is already exist
	        	$isExist = PropertyCategoryModel::where(['listingType' => $listingType, 'name' => $name])->where('id', '!=', $id)->exists();

	        	if ($isExist) {
	        		return response()->json([
	        			'error' => true,
						'eType' => 'final',
						'msg' => 'The name is already used in '.$listingType
	        		]);
	        	}

	        	$getPropertyCategory->name = $request->post('name');
	        	// $getPropertyCategory->slug = $request->post('slug');
	        	$getPropertyCategory->slug = Str::slug($request->post('name'));
	        	$getPropertyCategory->status = $request->post('status');
	        	$isUpdated = $getPropertyCategory->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Property category has been updated successfully.'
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

			if (!can('delete', 'propertyCategory')){
				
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

	        	//check if property type contains the property category
	        	$isExist = PropertyTypeModel::where('propertyCategory', $id)->exists();

	        	if ($isExist) {
	        		return response()->json([
	        			'error' => true,
						'eType' => 'final',
						'msg' => 'Cannot delete the category because it is already bieng used in property type.'
	        		]);
	        	}

	        	//check if data exist
	        	$getData = PropertyCategoryModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {
	        			
	        		//Delete Product
	        		$isDeleted = PropertyCategoryModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The property category has been deleted successfully.'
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
			if (!can('delete', 'propertyCategory')){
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
	        	$getData = PropertyCategoryModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		//check if property type contains the property category
		        	$isExist = PropertyTypeModel::whereIn('propertyCategory', $ids)->exists();

		        	if ($isExist) {
		        		return response()->json([
		        			'error' => true,
							'eType' => 'final',
							'msg' => 'Cannot delete the category because it is already bieng used in property type.'
		        		]);
		        	}

	        		//Delete Product
	        		$isDeleted = PropertyCategoryModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The property category has been deleted successfully.'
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

}