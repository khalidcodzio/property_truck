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

use App\Models\PdfModel;
use App\Models\MeetingModel;
use App\Models\AdminModel;

class Pdf extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'pdf')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Pdf',
			'pageTitle' => 'Pdf',
			'menu' => 'pdf',
		);

		return view('admin/pdf/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'pdf')){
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

		    $singleDelUrl = route('adminDeletePdf');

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
		    $totalRecords = PdfModel::join('meetings', 'pdf.page', '=', 'meetings.id')->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PdfModel::join('meetings', 'pdf.page', '=', 'meetings.id')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('pdf.title', 'like', '%' . $searchValue . '%')
			        ->orWhere('meetings.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('pdf.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('pdf.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PdfModel::join('meetings', 'pdf.page', '=', 'meetings.id')
		    ->select('pdf.*', 'meetings.title as meetingTitle')
		    ->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('pdf.title', 'like', '%' . $searchValue . '%')
			        ->orWhere('meetings.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('pdf.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('pdf.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('pdf.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditPdf', $id);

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

					if (!empty($record->pdf)) {
						if (getMediaExt($record->pdf) == 'mp3') {
							$pdf = '<a target="_blank" href="'.getImg($record->pdf).'"><img style="width:50px" src="'.url('/public/backend/media/mp3.png').'" /></a>';
						} else {
							$pdf = '<a target="_blank" href="'.getImg($record->pdf).'"><img style="width:50px" src="'.url('/public/backend/media/pdf.png').'" /></a>';
						}
					} else {
						$pdf = '<a target="_blank" href="'.$record->externalLink.'"><img style="width:50px" src="'.url('/public/backend/media/pdf.png').'" /></a>';
					}

					if (empty($record->pdf) && !empty($record->externalLink)) {
						$pdf = '<a class="badge badge-primary" target="_blank" href="'.$record->externalLink.'">External Link</a>';
					} elseif (empty($record->pdf) && empty($record->externalLink)) {
						$pdf = '-';
					}

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			          	"page" => $record->meetingTitle,
			          	"title" => $record->title,
			          	"pdf" => $pdf,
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

		if (!can('create', 'pdf')){
			return redirect(route('adminPdf'));
		}

		$pages = MeetingModel::latest()->get();

		$data = array(
			'title' => 'Pdf',
			'pageTitle' => 'Pdf',
			'menu' => 'pdf',
			'allowMedia' => true,
			'editor' => true,
			'pages' => $pages
		);

		return view('admin/pdf/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'pdf')){
			return redirect(route('adminPdf'));
		}

		$getData = PdfModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminPdf'));
		}

		$pdfUrl = getImg($getData->pdf);
		$thumbnailImg = url('/public/backend/media/pdf.png');
		$pages = MeetingModel::latest()->get();

		if (empty($getData->pdf)) {
			$thumbnailImg = asset('public/backend/media/svg/avatars/blank.svg');
		} elseif (getMediaExt($getData->pdf) == 'mp3') {
			$thumbnailImg = url('/public/backend/media/mp3.png');
		}

		$data = array(
			'title' => 'Pdf',
			'pageTitle' => 'Pdf',
			'menu' => 'pdf',
			'allowMedia' => true,
			'editor' => false,
			'pdf' => $getData,
			'pdfUrl' => $pdfUrl,
			'pdfImage' => $thumbnailImg,
			'pages' => $pages
		);

		return view('admin/pdf/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'pdf')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'page' => 'required|exists:meetings,id',
				'title' => 'required',
				'externalLink' => 'sometimes|nullable',
				'pdf' => 'sometimes|nullable|numeric',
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
	        		'page' => $request->post('page'),
	        		'title' => $request->post('title'),
	        		'externalLink' => $request->post('externalLink'),
	        		'pdf' => $request->post('pdf'),
	        		'isActive' => $request->post('status'),
	        	];

	        	$isAdded = PdfModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'Pdf has been added successfully.'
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

			if (!can('update', 'pdf')){
				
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
	            'page' => 'required|exists:meetings,id',
	            'title' => 'required',
	            'externalLink' => 'sometimes|nullable',
	            'status' => 'required|numeric|in:0,1',
	            'pdf' => 'sometimes|nullable|numeric',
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

	        	$getPdf = PdfModel::where(['id' => $id])->first();
	        	
	        	if (empty($getPdf)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}
	        	
	        	$getPdf->page = $request->post('page');
	        	$getPdf->title = $request->post('title');
	        	$getPdf->externalLink = $request->post('externalLink');
	        	$getPdf->isActive = $request->post('status');
	        	$getPdf->pdf = $request->post('pdf');
	        	$isUpdated = $getPdf->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Pdf changes has been updated successfully.'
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

			if (!can('delete', 'pdf')){
				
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
	        	$getData = PdfModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = PdfModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Pdf has been deleted successfully.'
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
			if (!can('delete', 'pdf')){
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
	        	$getData = PdfModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = PdfModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Pdf has been deleted successfully.'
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