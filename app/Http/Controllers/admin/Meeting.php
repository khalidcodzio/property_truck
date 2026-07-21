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

use App\Models\MeetingModel;
use App\Models\PdfModel;
use App\Models\AdminModel;

class Meeting extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'meeting')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Page',
			'pageTitle' => 'Page',
			'menu' => 'meeting',
		);

		return view('admin/meeting/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'meeting')){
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

		    $singleDelUrl = route('adminDeleteMeeting');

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
		    $totalRecords = MeetingModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = MeetingModel::select('meetings.*')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('meetings.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('meetings.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('meetings.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = MeetingModel::select('meetings.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('meetings.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('meetings.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('meetings.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('meetings.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditMeeting', $id);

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

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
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

	public function getPdf(Request $request) {
		if ($request->ajax()) {
	        $term = $request->get('term');
	        $meetingId = $request->get('meetingId');

	        if (!empty($term)) {
	            
	            $getPdfs = PdfModel::where('isActive', true)
	            	->where('page', $meetingId)
	            	->where('title', 'LIKE', '%' . $term . '%')
				    ->orWhere('pdf', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'title', 'pdf')
				    ->get()
				    ->map(function ($pdf) {
				        return [
				            'id' => $pdf->id,
				            'text' => "{$pdf->title}"
				        ];
				    });

				return response()->json([
				    'error' => false,
				    'results' => $getPdfs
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

	public function add(Request $request) {

		if (!can('create', 'meeting')){
			return redirect(route('adminMeeting'));
		}

		$data = array(
			'title' => 'Page',
			'pageTitle' => 'Page',
			'menu' => 'meeting',
			'allowMedia' => true,
			'editor' => true,
		);

		return view('admin/meeting/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'meeting')){
			return redirect(route('adminMeeting'));
		}

		$getData = MeetingModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminMeeting'));
		}

		// echo "<pre>";
		// print_r($getData->toArray());
		// die();

		$data = array(
			'title' => 'Page',
			'pageTitle' => 'Page',
			'menu' => 'meeting',
			'allowMedia' => true,
			'editor' => false,
			'meeting' => $getData,
			'meetings' => json_decode($getData->meetings),
			'metaData' => getMetaData('investorPdfPage', $getData->id),
		);

		return view('admin/meeting/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'meeting')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				// 'title' => 'required|numeric|exists:department,id',
	            'title' => 'required',
	            'slug' => 'required|unique:meetings,slug',
	            'status' => 'required|numeric|in:0,1',

	            // 'meetingName' => 'required|array|min:1',
		        // 'meetingName.*' => 'required|string',
		        
		        // 'meetingPdf' => 'required|array|min:1',
		        // 'meetingPdf.*' => 'required|array|min:1',
		        // 'meetingPdf.*.*' => 'required|integer',

		        'meetingName' => 'sometimes|nullable|array|min:1',
		        'meetingName.*' => 'sometimes|nullable|string',
		        
		        'meetingPdf' => 'sometimes|nullable|array|min:1',
		        'meetingPdf.*' => 'sometimes|nullable|array|min:1',
		        'meetingPdf.*.*' => 'sometimes|nullable|integer',
	        ], [
	        	'title.required' => 'Page heading is required',
	        	'meetingName.required' => 'Section heading is required.',
		        'meetingName.*.required' => 'Each section heading is required.',
		        'meetingPdf.required' => 'At least one PDF selection is required.',
		        'meetingPdf.*.required' => 'Each section must have at least one PDF.',
		        'meetingPdf.*.*.required' => 'Invalid PDF selection.',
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

	        	$meetings = [];

	        	$meetingName = $request->post('meetingName');
	        	$meetingPdf = $request->post('meetingPdf');

	        	if (!empty($meetingName)) {
	        		foreach ($meetingName as $key => $value) {
	        			$meetings[] = [
	        				'name' => $value,
	        				'pdfs' => $meetingPdf[$key] ?? []
	        			];
	        		}
	        	}

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'isActive' => $request->post('status'),
	        		'meetings' => !empty($meetings) ? json_encode($meetings, JSON_UNESCAPED_UNICODE) : null, // Properly encode
	        	];

	        	$isAdded = MeetingModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'Page has been added successfully.'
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

			if (!can('update', 'meeting')){
				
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
	            'slug' => 'required|unique:meetings,slug,'.$id,
	            'status' => 'required|numeric|in:0,1',

	            // 'meetingName' => 'required|array|min:1',
		        // 'meetingName.*' => 'required|string',
		        
		        // 'meetingPdf' => 'required|array|min:1',
		        // 'meetingPdf.*' => 'required|array|min:1',
		        // 'meetingPdf.*.*' => 'required|integer',

		        'meetingName' => 'sometimes|nullable|array|min:1',
		        'meetingName.*' => 'sometimes|nullable|string',
		        
		        'meetingPdf' => 'sometimes|nullable|array|min:1',
		        'meetingPdf.*' => 'sometimes|nullable|array|min:1',
		        'meetingPdf.*.*' => 'sometimes|nullable|integer',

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

	        ], [
	        	'title.required' => 'Page heading is required',
	        	'meetingName.required' => 'Section heading is required.',
		        'meetingName.*.required' => 'Each section heading is required.',
		        'meetingPdf.required' => 'At least one PDF selection is required.',
		        'meetingPdf.*.required' => 'Each section must have at least one PDF.',
		        'meetingPdf.*.*.required' => 'Invalid PDF selection.',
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

	        	$getMeeting = MeetingModel::where(['id' => $id])->first();
	        	
	        	if (empty($getMeeting)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$meetings = [];

	        	$meetingName = $request->post('meetingName');
	        	$meetingPdf = $request->post('meetingPdf');

	        	if (!empty($meetingName)) {
	        		foreach ($meetingName as $key => $value) {
	        			$meetings[] = [
	        				'name' => $value,
	        				'pdfs' => $meetingPdf[$key] ?? []
	        			];
	        		}
	        	}

	        	$getMeeting->title = $request->post('title');
	        	$getMeeting->slug = Str::slug($request->post('slug'));
	        	$getMeeting->isActive = $request->post('status');
	        	$getMeeting->meetings = !empty($meetings) ? json_encode($meetings, JSON_UNESCAPED_UNICODE) : null;
	        	$isUpdated = $getMeeting->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $getMeeting->id,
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
						'msg' => 'Page changes has been updated successfully.'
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

			if (!can('delete', 'meeting')){
				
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
	        	$getData = MeetingModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//check if pdf exist
	        		$isPdfExist = PdfModel::where('page', $id)->count();

	        		if ($isPdfExist) {
	        			return response()->json([
	        				'error' => true,
							'eType' => 'final',
							'msg' => 'Please delete the assigned PDF before deleting the page.'
	        			]);
	        		}

	        		//Delete Product
	        		$isDeleted = MeetingModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Meeting has been deleted successfully.'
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
			if (!can('delete', 'meeting')){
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
	        	$getData = MeetingModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		//check if pdf exist
	        		$isPdfExist = PdfModel::whereIn('page', $ids)->count();

	        		if ($isPdfExist) {
	        			return response()->json([
	        				'error' => true,
							'eType' => 'final',
							'msg' => 'Please delete the assigned PDF before deleting the page.'
	        			]);
	        		}

	        		$isDeleted = MeetingModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Meeting has been deleted successfully.'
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