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

use App\Models\CountryModel;
use App\Models\StateModel;
use App\Models\CityModel;
use App\Models\AdminModel;

class City extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'city')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Cities',
			'pageTitle' => 'Cities',
			'menu' => 'city',
		);

		return view('admin/city/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'city')){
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

		    $singleDelUrl = route('adminDeleteCity');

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
		    $totalRecords = CityModel::join('countries', 'cities.countryId', '=', 'countries.id')
		    ->join('states', 'cities.stateId', '=', 'states.id')
		    ->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = CityModel::select('cities.*', 'countries.country as countryName', 'states.state as stateName')
		    ->join('countries', 'cities.countryId', '=', 'countries.id')
		    ->join('states', 'cities.stateId', '=', 'states.id')
		    ->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('cities.city', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('countries.country', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('states.state', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('cities.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('cities.status', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = CityModel::select('cities.*', 'countries.country as countryName', 'states.state as stateName')
		    ->join('countries', 'cities.countryId', '=', 'countries.id')
		    ->join('states', 'cities.stateId', '=', 'states.id')
		    ->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('cities.city', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('countries.country', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('states.state', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active') {
			        	$query->orWhere('cities.status', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('cities.status', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('cities.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditCity', $id);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-city-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">
									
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

					if ($record->status) {
						$status = '<div class="badge badge-success">Active</div>';
					} else {
						$status = '<div class="badge badge-danger">Inactive</div>';
					}

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			          	"country" => $record->countryName,
			          	"state" => $record->stateName,
			          	"city" => $record->city,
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

		if (!can('create', 'city')){
			return redirect(route('adminState'));
		}

		// $countryList = CountryModel::from('countries as a')
	    // ->select('a.*')
	    // ->join('states as b', 'b.countryId', '=', 'a.id')
	    // ->orderBy('a.country')
	    // ->groupBy('a.id')
	    // ->get();

	    $countryList = CountryModel::from('countries as a')
	    ->select('a.*')
	    ->join('states as b', 'b.countryId', '=', 'a.id')
	    ->orderBy('a.country')
	    ->groupBy('a.id')
	    ->get();

	    $stateList = $countryList->count()? StateModel::latest()->where('status', true)->where('countryId', $countryList[0]->id)->get() : [];

		$data = array(
			'title' => 'Cities',
			'pageTitle' => 'Cities',
			'menu' => 'city',
			'allowMedia' => false,
			'editor' => false,
			'countryList' => $countryList,
			'stateList' => $stateList
		);

		return view('admin/city/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'city')){
			return redirect(route('adminCity'));
		}

		$getData = CityModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminCity'));
		}

		$countryList = CountryModel::from('countries as a')
	    ->select('a.*')
	    ->join('states as b', 'b.countryId', '=', 'a.id')
	    ->orderBy('a.country')
	    ->groupBy('a.id')
	    ->where('a.isActive', true)
	    ->get();

	   	$stateList = StateModel::from('states as a')
	   	->select('a.*')
	    ->where('a.countryId', $getData->countryId)
	    ->orderBy('state')
	    ->get();

		$data = array(
			'title' => 'Cities',
			'pageTitle' => 'Cities',
			'menu' => 'city',
			'allowMedia' => false,
			'editor' => false,
			'city' => $getData,
			'countryList' => $countryList,
			'stateList' => $stateList,
		);

		return view('admin/city/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'city')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'country' => 'required|numeric|exists:countries,id',
				'state' => 'required|numeric|exists:states,id',
	            'city' => 'required',
	            'slug' => 'required|unique:cities,slug',
	            'status' => 'required|numeric|in:0,1',
	        ])->setAttributeNames([
	        	'state' => 'province'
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

	        	$country = $request->post('country');
	        	$state = $request->post('state');
	        	$city = $request->post('city');
	        	$slug = $request->post('slug');

	        	//check if same city exist in the country
	        	$isExist = CityModel::where(['countryId' => $country, 'stateId' => $state, 'city' => $city])->exists();

	        	if ($isExist) {
	        		return response()->json([
						'error' => true,
						'eType' => 'final',
						'msg' => 'The city name already exists in the state.'
					]);
	        	}

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'countryId' => $country,
	        		'stateId' => $state,
	        		'city' => $city,
	        		'slug' => Str::slug($request->post('slug')),
	        		'status' => $request->post('status'),
	        	];

	        	$isAdded = CityModel::create($obj);

	        	if ($isAdded) {
    				$this->status = array(
						'error' => false,								
						'msg' => 'City has been added successfully.'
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

			if (!can('update', 'city')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);
			}

			$id = $request->post('id');

			$validator = Validator::make($request->post(), [
				'country' => 'required|numeric|exists:countries,id',
				'state' => 'required|numeric|exists:states,id',
	            'city' => 'required',
	            'slug' => 'required|unique:cities,slug,'.$id,
	            'status' => 'required|numeric|in:0,1',
	            'id' => 'required|numeric'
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

	        	$country = $request->post('country');
	        	$state = $request->post('state');
	        	$city = $request->post('city');
	        	$slug = $request->post('slug');

	        	//check if same city exist in the country
	        	$isExist = CityModel::where(['countryId' => $country, 'stateId' => $state, 'city' => $city])
	        	->where('id', '!=', $id)->exists();

	        	if ($isExist) {
	        		return response()->json([
						'error' => true,
						'eType' => 'final',
						'msg' => 'The city name already exists in the state.'
					]);
	        	}

	        	$obj = [
	        		'countryId' => $country,
	        		'stateId' => $state,
	        		'city' => $city,
	        		'slug' => Str::slug($request->post('slug')),
	        		'status' => $request->post('status'),
	        	];

	        	$isUpdated = CityModel::where('id', $id)->update($obj);

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'City has been updated successfully.'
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

			if (!can('delete', 'city')){
				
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
	        	$getData = CityModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		//Delete Product
	        		$isDeleted = CityModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'City has been deleted successfully.'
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
			if (!can('delete', 'city')){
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
	        	$getData = CityModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$isDeleted = CityModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'City has been deleted successfully.'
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

	public function fetchStates(Request $request) {
		if ($request->ajax()) {

			//check permissions
			if (!can('read', 'city')){
				return response()->json([
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				]);
			}

			$countryId = $request->post('countryId');

        	$stateOptions = '<option value="">Select State</option>';

			$stateList = StateModel::latest()->where('status', true)->where('countryId', $countryId)->get();

			if (!empty($stateList)) {
				foreach ($stateList as $state) {
					$stateOptions .= '<option value="'.$state->id.'">'.$state->state.'</option>'; 
				}
			}

			return response()->json([
				'error' => false,
				'stateOptions' => $stateOptions,
			]);

		}

		return response()->json([
			'error' => true,
			'eType' => 'final',
			'msg' => 'Something went wrong.'
		]);
	}

}