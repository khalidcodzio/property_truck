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

use App\Models\ResourceLibraryModel;
use App\Models\AdminModel;

class ResourceLibrary extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'resourceLibrary')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Resource Library',
			'pageTitle' => 'Resource Library',
			'menu' => 'resource-library',
		);

		return view('admin/resourceLibrary/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'resourceLibrary')){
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

		    $singleDelUrl = route('adminDeleteResourceLibrary');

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
		    $totalRecords = ResourceLibraryModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = ResourceLibraryModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('resourceLibrary.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('resourceLibrary.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('resourceLibrary.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = ResourceLibraryModel::skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('resourceLibrary.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('resourceLibrary.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('resourceLibrary.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('resourceLibrary.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditResourceLibrary', $id);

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

					

					if (getMediaExt($record->pdf) == 'pdf') {
						$pdf = '<a target="_blank" href="'.getImg($record->pdf).'"><img style="width:50px" src="'.url('/public/backend/media/pdf.png').'" /></a>';
					} else {
						$pdf = '<a target="_blank" href="'.getImg($record->pdf).'"><img style="width:50px" src="'.getImgNew($record->pdf).'" /></a>';
					}

					$thumbnail = '<img style="width:50px" src="'.getImg($record->thumbnail).'" />';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"thumbnail" => $thumbnail,
			        	"pdf" => $pdf,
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

		if (!can('create', 'resourceLibrary')){
			return redirect(route('adminResourceLibrary'));
		}

		$data = array(
			'title' => 'Resource Library',
			'pageTitle' => 'Resource Library',
			'menu' => 'resource-library',
			'allowMedia' => true,
			'editor' => false,
		);

		return view('admin/resourceLibrary/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'resourceLibrary')){
			return redirect(route('adminResourceLibrary'));
		}

		$getData = ResourceLibraryModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminResourceLibrary'));
		}

		if (getMediaExt($getData->pdf) == 'pdf') {
			$pdfImage = url('/public/backend/media/pdf.png');
		} else {
			$pdfImage = getImgNew($getData->pdf);
		}

		$pdfUrl = getImg($getData->pdf);

		$data = array(
			'title' => 'Resource Library',
			'pageTitle' => 'Resource Library',
			'menu' => 'resource-library',
			'allowMedia' => true,
			'editor' => false,
			'resource' => $getData,
			'pdfImage' => $pdfImage,
			'pdfUrl' => $pdfUrl,
			'thumbnailImage' => getImg($getData->thumbnail),
		);

		return view('admin/resourceLibrary/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'resourceLibrary')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'title' => 'required',
	            'thumbnailImage' => 'required|numeric',
	            'media' => 'required|numeric',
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

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'pdf' => $request->post('media'),
	        		'thumbnail' => $request->post('thumbnailImage'),
	        		'isActive' => $request->post('status'),
	        	];

	        	$isAdded = ResourceLibraryModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'The resource has been added successfully.'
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

			if (!can('update', 'resourceLibrary')){
				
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
	            'thumbnailImage' => 'required|numeric',
	            'media' => 'required|numeric',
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

	        	$getData = ResourceLibraryModel::where(['id' => $id])->first();
	        	
	        	if (empty($getData)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getData->title = $request->post('title');
	        	$getData->isActive = $request->post('status');
	        	$getData->thumbnail = $request->post('thumbnailImage');
	        	$getData->pdf = $request->post('media');
	        	$isUpdated = $getData->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'The resource has been updated successfully.'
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

			if (!can('delete', 'resourceLibrary')){
				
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
	        	$getData = ResourceLibraryModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = ResourceLibraryModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The resource has been deleted successfully.'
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
			if (!can('delete', 'resourceLibrary')){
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
	        	$getData = ResourceLibraryModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = ResourceLibraryModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The resource has been deleted successfully.'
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