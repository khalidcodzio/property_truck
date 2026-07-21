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

use App\Models\InvestorModel;
use App\Models\InvestorContactModel;
use App\Models\DepartmentModel;
use App\Models\AdminModel;

class InvestorContact extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'investorContact')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Investor Contact',
			'pageTitle' => 'Investor Contact',
			'menu' => 'investorContact',
		);

		return view('admin/investorContact/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'investorContact')){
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

		    $singleDelUrl = route('adminDeleteInvestorContact');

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
		    $totalRecords = InvestorContactModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = InvestorContactModel::select('investorContact.*')->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('investorContact.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('investorContact.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('investorContact.isActive', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = InvestorContactModel::select('investorContact.*')->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('investorContact.title', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('investorContact.isActive', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('investorContact.isActive', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('investorContact.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditInvestorContact', $id);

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

					$thumbnailImg = '<img style="width:50px" src="'.getImgNew($record->thumbnail).'" />';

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

	public function getInvestor(Request $request) {
		if ($request->ajax()) {
	        $term = $request->get('term');

	        if (!empty($term)) {
	            
	            $getInvestors = InvestorModel::where('isActive', true)
	            	->where('name', 'LIKE', '%' . $term . '%')
				    ->orWhere('designation', 'LIKE', '%' . $term . '%')
				    ->orWhere('phone1', 'LIKE', '%' . $term . '%')
				    ->orWhere('phone2', 'LIKE', '%' . $term . '%')
				    ->orWhere('email1', 'LIKE', '%' . $term . '%')
				    ->orWhere('email2', 'LIKE', '%' . $term . '%')
				    ->limit(10)
				    ->select('id', 'name', 'designation', 'email1', 'phone1')
				    ->get()
				    ->map(function ($investor) {
				        return [
				            'id' => $investor->id,
				            'text' => "{$investor->name} - ({$investor->designation})"
				        ];
				    });

				return response()->json([
				    'error' => false,
				    'results' => $getInvestors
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

		if (!can('create', 'investorContact')){
			return redirect(route('adminInvestorContact'));
		}

		$departmentList = DepartmentModel::latest()->get();

		$data = array(
			'title' => 'Investor',
			'pageTitle' => 'Investor',
			'menu' => 'investorContact',
			'allowMedia' => true,
			'editor' => true,
			'departmentList' => $departmentList
		);

		return view('admin/investorContact/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'investorContact')){
			return redirect(route('adminInvestorContact'));
		}

		$getData = InvestorContactModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminInvestorContact'));
		}

		$data = array(
			'title' => 'Investor Contact',
			'pageTitle' => 'Investor Contact',
			'menu' => 'investorContact',
			'allowMedia' => true,
			'editor' => true,
			'investorContact' => $getData,
			'section1' => json_decode($getData->section1),
			'section2' => json_decode($getData->section2),
			'section3' => json_decode($getData->section3),
			'metaData' => getMetaData('investorContact', $getData->id),
		);

		return view('admin/investorContact/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'investorContact')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [				
	            'title' => 'required',
	            'slug' => 'required|unique:investorContact,slug',
	            'status' => 'required|numeric|in:0,1',
	            
	            'section1Heading' => 'required',
	            'section1Investors' => 'required|array|min:1',
	            'section1Status' => 'required|numeric|in:0,1',

	            'section2LeftDescription' => 'required',
	            'section2RightTitle' => 'required',
	            'section2RightAddress' => 'required',
	            'section2RightPhoneNumber' => 'required',
	            'section2RightEmail' => 'required',
	            'section2Status' => 'required|numeric|in:0,1',

	            'section3Heading' => 'required',
	            'section3Investors' => 'required|array|min:1',
	            'section3Status' => 'required|numeric|in:0,1',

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
	        	
	        ])->setAttributeNames([
			    'section1Heading' => 'heading',
			    'section1Investors' => 'investors',
			    'section1Status' => 'status',
			    'section2LeftDescription' => 'description',
			    'section2RightTitle' => 'title',
			    'section2RightAddress' => 'address',
			    'section2RightPhoneNumber' => 'phone number',
			    'section2RightEmail' => 'email',
			    'section2Status' => 'status',
			    'section3Heading' => 'heading',
			    'section3Investors' => 'investors',
			    'section3Status' => 'status',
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

	        	$section1 = [
	        		'heading' => $request->post('section1Heading'),
	        		'investors' => $request->post('section1Investors'),
	        		'status' => $request->post('section1Status')
	        	];

	        	$section2 = [
	        		'status' => $request->post('section2Status'),
	        		'left' => [
	        			'description' => $request->post('section2LeftDescription')
	        		],
	        		'right' => [
	        			'title' => $request->post('section2RightTitle'),
	        			'address' => $request->post('section2RightAddress'),
	        			'phone' => $request->post('section2RightPhoneNumber'),
	        			'email' => $request->post('section2RightEmail'),
	        		]
	        	];

	        	$section3 = [
	        		'status' => $request->post('section3Status'),
	        		'heading' => $request->post('section3Heading'),
	        		'investors' => $request->post('section3Investors'),
	        	];

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),

	        		'section1' => !empty($section1) ? json_encode($section1, JSON_UNESCAPED_UNICODE) : null,
	        		'section2' => !empty($section2) ? json_encode($section2, JSON_UNESCAPED_UNICODE) : null,
	        		'section3' => !empty($section3) ? json_encode($section3, JSON_UNESCAPED_UNICODE) : null,

	        		'isActive' => $request->post('status'),
	        	];

	        	$isAdded = InvestorContactModel::create($obj);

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
						'msg' => 'Investor Contact has been added successfully.'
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

			if (!can('update', 'investorContact')){
				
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
	            'slug' => 'required|unique:investorContact,slug,'.$id,

	            'status' => 'required|numeric|in:0,1',
	            
	            'section1Heading' => 'required',
	            'section1Investors' => 'required|array|min:1',
	            'section1Status' => 'required|numeric|in:0,1',

	            'section2LeftDescription' => 'required',
	            'section2RightTitle' => 'required',
	            'section2RightAddress' => 'required',
	            'section2RightPhoneNumber' => 'required',
	            'section2RightEmail' => 'required',
	            'section2Status' => 'required|numeric|in:0,1',

	            'section3Heading' => 'required',
	            'section3Investors' => 'required|array|min:1',
	            'section3Status' => 'required|numeric|in:0,1',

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
			    'section1Heading' => 'heading',
			    'section1Investors' => 'investors',
			    'section1Status' => 'status',
			    'section2LeftDescription' => 'description',
			    'section2RightTitle' => 'title',
			    'section2RightAddress' => 'address',
			    'section2RightPhoneNumber' => 'phone number',
			    'section2RightEmail' => 'email',
			    'section2Status' => 'status',
			    'section3Heading' => 'heading',
			    'section3Investors' => 'investors',
			    'section3Status' => 'status',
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

	        	$getInvestorContact = InvestorContactModel::where(['id' => $id])->first();
	        	
	        	if (empty($getInvestorContact)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$section1 = [
	        		'heading' => $request->post('section1Heading'),
	        		'investors' => $request->post('section1Investors'),
	        		'status' => $request->post('section1Status')
	        	];

	        	$section2 = [
	        		'status' => $request->post('section2Status'),
	        		'left' => [
	        			'description' => $request->post('section2LeftDescription')
	        		],
	        		'right' => [
	        			'title' => $request->post('section2RightTitle'),
	        			'address' => $request->post('section2RightAddress'),
	        			'phone' => $request->post('section2RightPhoneNumber'),
	        			'email' => $request->post('section2RightEmail'),
	        		]
	        	];

	        	$section3 = [
	        		'status' => $request->post('section3Status'),
	        		'heading' => $request->post('section3Heading'),
	        		'investors' => $request->post('section3Investors'),
	        	];

	        	$getInvestorContact->title = $request->post('title');
	        	$getInvestorContact->slug = Str::slug($request->post('slug'));
	        	$getInvestorContact->section1 = !empty($section1) ? json_encode($section1, JSON_UNESCAPED_UNICODE) : null;
	        	$getInvestorContact->section2 = !empty($section2) ? json_encode($section2, JSON_UNESCAPED_UNICODE) : null;
	        	$getInvestorContact->section3 = !empty($section3) ? json_encode($section3, JSON_UNESCAPED_UNICODE) : null;
	        	$getInvestorContact->isActive = $request->post('status');
	        	$isUpdated = $getInvestorContact->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $getInvestorContact->id,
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
						'msg' => 'Investor contact changes has been updated successfully.'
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

			if (!can('delete', 'investorContact')){
				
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
	        	$getData = InvestorContactModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('investorContact', $id);

	        		//Delete Product
	        		$isDeleted = InvestorContactModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Investor contact has been deleted successfully.'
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
			if (!can('delete', 'investorContact')){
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
	        	$getData = InvestorContactModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('investorContact', $ids);

	        		$isDeleted = InvestorContactModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Investor contact has been deleted successfully.'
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