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

use App\Models\CommitteeModel;
use App\Models\DepartmentModel;
use App\Models\AdminModel;

class Committee extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'committee')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Committee',
			'pageTitle' => 'Committee',
			'menu' => 'committee',
		);

		return view('admin/committee/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'committee')){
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

		    $singleDelUrl = route('adminDeleteCommittee');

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
		    $totalRecords = CommitteeModel::join('department', 'committee.department', '=', 'department.id')->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = CommitteeModel::select('committee.*', 'department.title as departmentTitle')->join('department', 'committee.department', '=', 'department.id')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('committee.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.position', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.designation', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.din', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('department.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('department.displayOrder', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('committee.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('committee.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = CommitteeModel::select('committee.*', 'department.title as departmentTitle')->join('department', 'committee.department', '=', 'department.id')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('committee.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.position', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.designation', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('committee.din', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('department.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('department.displayOrder', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('committee.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('committee.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('committee.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditCommittee', $id);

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
			          	"department" => $record->departmentTitle,
			          	"name" => $record->name,
			          	"position" => $record->position,
			          	"designation" => $record->designation,
			          	"din" => $record->din,
			          	"displayOrder" => $record->displayOrder,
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

		if (!can('create', 'committee')){
			return redirect(route('adminCommittee'));
		}

		$departmentList = DepartmentModel::latest()->get();

		$data = array(
			'title' => 'Committee',
			'pageTitle' => 'Committee',
			'menu' => 'committee',
			'allowMedia' => true,
			'editor' => true,
			'departmentList' => $departmentList
		);

		return view('admin/committee/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'committee')){
			return redirect(route('adminCommittee'));
		}

		$getData = CommitteeModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminCommittee'));
		}

		$departmentList = DepartmentModel::latest()->get();

		$data = array(
			'title' => 'Solution',
			'pageTitle' => 'Solution',
			'menu' => 'solutions',
			'allowMedia' => true,
			'editor' => true,
			'committee' => $getData,
			'thumbnailImg' => getImg($getData->thumbnail),
			'departmentList' => $departmentList,
			'metaData' => getMetaData('committee', $getData->id),
		);

		return view('admin/committee/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'committee')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'department' => 'required|numeric|exists:department,id',
	            'name' => 'required',
	            'slug' => 'required|unique:committee,slug',
	            'position' => 'required',
	            'designation' => 'sometimes|nullable',
	            'din' => 'sometimes|nullable',
	            'displayOrder' => 'required|numeric|min:1',
	            'status' => 'required|numeric|in:0,1',
	            'visibility' => 'required|numeric|in:0,1',
	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'thumbnailImg' => 'required|numeric',

	            'pageHeading' => 'sometimes|nullable',

	            //meta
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

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'department' => $request->post('department'),
	        		'name' => $request->post('name'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'position' => $request->post('position'),
	        		'designation' => $request->post('designation'),
	        		'din' => $request->post('din'),
	        		'shortDescription' => $request->post('shortDescription'),
	        		'description' => $request->post('description'),
	        		'thumbnail' => $request->post('thumbnailImg'),
	        		'isActive' => $request->post('status'),
	        		'visibility' => $request->post('visibility'),
	        		'displayOrder' => $request->post('displayOrder'),
	        		'pageHeading' => $request->post('pageHeading'),
	        	];

	        	$isAdded = CommitteeModel::create($obj);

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
						'msg' => 'Committee has been added successfully.'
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

			if (!can('update', 'committee')){
				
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
	            'department' => 'required|numeric|exists:department,id',
	            'name' => 'required',
	            'slug' => 'required|unique:committee,slug,'.$id,
	            'position' => 'required',
	            'designation' => 'sometimes|nullable',
	            'din' => 'sometimes|nullable',
	            'displayOrder' => 'required|numeric|min:1',
	            'status' => 'required|numeric|in:0,1',
	            'visibility' => 'required|numeric|in:0,1',
	            'shortDescription' => 'sometimes|nullable',
	            'description' => 'sometimes|nullable',
	            'thumbnailImg' => 'required|numeric',

	            'pageHeading' => 'sometimes|nullable',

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

	        	$getCommittee = CommitteeModel::where(['id' => $id])->first();
	        	
	        	if (empty($getCommittee)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getCommittee->department = $request->post('department');
	        	$getCommittee->name = $request->post('name');
	        	$getCommittee->slug = Str::slug($request->post('slug'));
	        	$getCommittee->position = $request->post('position');
	        	$getCommittee->designation = $request->post('designation');
	        	$getCommittee->din = $request->post('din');
	        	$getCommittee->shortDescription = $request->post('shortDescription');
	        	$getCommittee->description = $request->post('description');
	        	$getCommittee->thumbnail = $request->post('thumbnailImg');
	        	$getCommittee->isActive = $request->post('status');
	        	$getCommittee->visibility = $request->post('visibility');
	        	$getCommittee->displayOrder = $request->post('displayOrder');
	        	$getCommittee->pageHeading = $request->post('pageHeading');
	        	$isUpdated = $getCommittee->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $getCommittee->id,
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
						'msg' => 'Committee changes has been updated successfully.'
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

			if (!can('delete', 'committee')){
				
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
	        	$getData = CommitteeModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('committee', $id);

	        		//Delete Product
	        		$isDeleted = CommitteeModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Committee has been deleted successfully.'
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
			if (!can('delete', 'committee')){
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
	        	$getData = CommitteeModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('committee', $ids);

	        		$isDeleted = CommitteeModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Committee has been deleted successfully.'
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