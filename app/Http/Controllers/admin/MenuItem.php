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

use App\Models\MenuItemModel;
use App\Models\AdminModel;

class MenuItem extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'menuItem')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Menu Item',
			'pageTitle' => 'Menu Item',
			'menu' => 'menuItem',
		);

		return view('admin/menuItem/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'menuItem')){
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

		    $singleDelUrl = route('adminDeleteMenuItem');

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
		    $totalRecords = MenuItemModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = MenuItemModel::select('menuItem.*')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('menuItem.name', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'yes') {
			        	$query->orWhere('menuItem.clickable', 'like', '%1%');
			        	$query->orWhere('menuItem.megamenu', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('menuItem.clickable', 'like', '%0%');
			        	$query->orWhere('menuItem.megamenu', 'like', '%0%');
			        }

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('menuItem.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('menuItem.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = MenuItemModel::select('menuItem.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('menuItem.name', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'yes') {
			        	$query->orWhere('menuItem.clickable', 'like', '%1%');
			        	$query->orWhere('menuItem.megamenu', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('menuItem.clickable', 'like', '%0%');
			        	$query->orWhere('menuItem.megamenu', 'like', '%0%');
			        }

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('menuItem.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('menuItem.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('menuItem.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditMenuItem', $id);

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

					if ($record->clickable) {
						$clickable = '<div class="badge badge-success">Yes</div>';
					} else {
						$clickable = '<div class="badge badge-danger">No</div>';
					}

					if ($record->megamenu) {
						$megamenu = '<div class="badge badge-success">Yes</div>';
					} else {
						$megamenu = '<div class="badge badge-danger">No</div>';
					}

					$thumbnailImg = '<img style="width:50px" src="'.getImg($record->thumbnail).'" />';

					$menuLink = !empty($record->link)? '<a href="'.$record->link.'">Link</a>':'-';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			          	"menu" => $record->name,
			          	"link" => $menuLink,
			          	"clickable" => $clickable,
			          	"megamenu" => $megamenu,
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

		if (!can('create', 'menuItem')){
			return redirect(route('adminMenuItem'));
		}

		$menuItemList = MenuItemModel::latest()->where(['isActive' => true, 'megamenu' => false])->get();

		$data = array(
			'title' => 'Menu Item',
			'pageTitle' => 'Menu Item',
			'menu' => 'menuItem',
			'allowMedia' => true,
			'editor' => true,
			'menuItemList' => $menuItemList,
		);

		return view('admin/menuItem/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'menuItem')){
			return redirect(route('adminMenuItem'));
		}

		$getData = MenuItemModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminMenuItem'));
		}

		$menuItemList = MenuItemModel::latest()->where(['isActive' => true, 'megamenu' => false])->get();

		$data = array(
			'title' => 'Menu Item',
			'pageTitle' => 'Menu Item',
			'menu' => 'menuItem',
			'allowMedia' => true,
			'editor' => true,
			'menuItemList' => $menuItemList,
			'menuItem' => $getData,
			'thumbnailImg' => getImg($getData->thumbnail),
		);

		return view('admin/menuItem/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'menuItem')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'name' => 'required',
	            'link' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'clickable' => 'required|numeric|in:0,1',
	            'megaMenu' => 'required|numeric|in:0,1',
	            'status' => 'required|numeric|in:0,1',
	            'menuItemImage' => 'sometimes|nullable|numeric',
	            'submenu1' => 'sometimes|nullable|array|min:1',
	            'submenu2' => 'sometimes|nullable|array|min:1',
	            'submenu3' => 'sometimes|nullable|array|min:1',
	            'submenu4' => 'sometimes|nullable|array|min:1',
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

	        	$submenu1 = $submenu2 = $submenu3 = $submenu4 = null;

	        	if (!empty($request->post('submenu1'))) {
	        		$submenu1 = json_encode($request->post('submenu1'));
	        	}

	        	if (!empty($request->post('submenu2'))) {
	        		$submenu2 = json_encode($request->post('submenu2'));
	        	}

	        	if (!empty($request->post('submenu3'))) {
	        		$submenu3 = json_encode($request->post('submenu3'));
	        	}

	        	if (!empty($request->post('submenu4'))) {
	        		$submenu4 = json_encode($request->post('submenu4'));
	        	}

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'name' => $request->post('name'),
	        		'link' => $request->post('link') ?? '#',
	        		'description' => $request->post('description'),
	        		'clickable' => $request->post('clickable'),
	        		'megamenu' => $request->post('megaMenu'),
	        		'isActive' => $request->post('status'),
	        		'thumbnail' => $request->post('menuItemImage'),
	        		'submenu1' => $submenu1,
	        		'submenu2' => $submenu2,
	        		'submenu3' => $submenu3,
	        		'submenu4' => $submenu4,
	        	];

	        	$isAdded = MenuItemModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'Menu item has been added successfully.'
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

			if (!can('update', 'menuItem')){
				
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
	        	'name' => 'required',
	            'link' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'clickable' => 'required|numeric|in:0,1',
	            'megaMenu' => 'required|numeric|in:0,1',
	            'status' => 'required|numeric|in:0,1',
	            'menuItemImage' => 'sometimes|nullable|numeric',
	            'submenu1' => 'sometimes|nullable|array|min:1',
	            'submenu2' => 'sometimes|nullable|array|min:1',
	            'submenu3' => 'sometimes|nullable|array|min:1',
	            'submenu4' => 'sometimes|nullable|array|min:1',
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

	        	$getMenuItem = MenuItemModel::where(['id' => $id])->first();
	        	
	        	if (empty($getMenuItem)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getMenuItem->name = $request->post('name');
	        	$getMenuItem->link = $request->post('link');
	        	$getMenuItem->description = $request->post('description');
	        	$getMenuItem->thumbnail = $request->post('menuItemImage');
	        	$getMenuItem->clickable = $request->post('clickable');
	        	$getMenuItem->megamenu = $request->post('megamenu');
	        	$getMenuItem->submenu1 = $request->post('submenu1');
	        	$getMenuItem->submenu2 = $request->post('submenu2');
	        	$getMenuItem->submenu3 = $request->post('submenu3');
	        	$getMenuItem->submenu4 = $request->post('submenu4');
	        	$getMenuItem->isActive = $request->post('status');
	        	$isUpdated = $getMenuItem->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Menu item changes has been updated successfully.'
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

			if (!can('delete', 'menuItem')){
				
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
	        	$getData = MenuItemModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = MenuItemModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Menu has been deleted successfully.'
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
			if (!can('delete', 'menuItem')){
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
	        	$getData = MenuItemModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = MenuItemModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Menu has been deleted successfully.'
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