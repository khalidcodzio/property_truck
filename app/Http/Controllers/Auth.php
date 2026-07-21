<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;

use Carbon\Carbon;

use App\Models\UserModel;
use App\Models\AreaModel;
use App\Models\PropertyTypeModel;
use App\Models\PropertyCategoryModel;

use App\Models\AmenityModel;
use App\Models\StateModel;
use App\Models\CityModel;
use App\Models\PropertyModel;
use App\Models\PropertyAmenityModel;
use App\Models\PropertyNeighbourhoodModel;
use App\Models\PropertyDocsModel;
use App\Models\LeadModel;

class Auth extends Controller {

	public function dashboard() {

		$totalProperty = PropertyModel::where(['userId' => isUserLoggedIn('id')])->count();
		$activeProperty = PropertyModel::where(['userId' => isUserLoggedIn('id'), 'status' => 'active'])->count();
		$inactiveProperty = PropertyModel::where(['userId' => isUserLoggedIn('id'), 'status' => 'inactive'])->count();
		$pendingProperty = PropertyModel::where(['userId' => isUserLoggedIn('id'), 'adminStatus' => 'pending'])->count();
		$approvedProperty = PropertyModel::where(['userId' => isUserLoggedIn('id'), 'adminStatus' => 'approved'])->count();

		$data = array(
			'title' => 'Dashboard',
			'pageTitle' => 'Dashboard',
			'menu' => 'dashboard',
			'totalProperty' => $totalProperty,
			'activeProperty' => $activeProperty,
			'inactiveProperty' => $inactiveProperty,
			'pendingProperty' => $pendingProperty,
			'approvedProperty' => $approvedProperty,
		);
		
		return view('user/dashboard/vwUserDashboard', $data);

	}

	public function accountSettingsOld(Request $request) {	

		$userId = isUserLoggedIn('id');
		$userData = UserModel::where('id', $userId)->first();

		$profilePicture = "../public/backend/media/svg/avatars/blank.svg";

		if (!empty($userData->profile)) {
			$profilePicture = getImg($userData->profile);
		}
		
		$data = array(
			'title' => 'Account Settings',
			'pageTitle' => 'Account Settings',
			'menu' => 'account-settings',
			'allowMedia' => true,
			'user' => $userData,
			'profilePicture' => $profilePicture
		);
		
		return view('user/account/vwUserAccountSettings', $data);

	}

	public function accountSettings(Request $request) {	

		$userId = isUserLoggedIn('id');
		$userData = UserModel::where('id', $userId)->first();

		$profilePicture = "../public/backend/media/svg/avatars/blank.svg";

		if (!empty($userData->profile)) {
			$profilePicture = getImg($userData->profile);
		}
		
		$data = array(
			'title' => 'Account Settings',
			'pageTitle' => 'Account Settings',
			'menu' => 'account-settings',
			'allowMedia' => true,
			'user' => $userData,
			'profilePicture' => $profilePicture
		);
		
		return view('frontend/user/vwUserAccountSettings', $data);

	}

	public function managePropertyOld(Request $request) {

		$data = array(
			'title' => 'Property',
			'pageTitle' => 'Property',
			'menu' => 'property',
		);

		return view('user/property/index', $data);

	}

	public function manageProperty(Request $request) {

		$data = [
			'title' => 'Property',
		];

		return view('frontend/user/property/manage', $data);

	}

	public function managePropertyLeads(Request $request) {

		$data = [
			'title' => 'Property Leads',
		];

		return view('frontend/user/property/leads', $data);

	}

	public function getProperty(Request $request) {
		if ($request->ajax()) {

			$userId = isUserLoggedIn('id');

			$draw = $request->get('draw');
			
		    $start = $request->get("start");
		    $rowperpage = $request->get("length"); // Rows display per page
		    $inputName = $request->get('field');

		    $singleDelUrl = route('deleteUserProperty');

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
		    $totalRecords = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		    ->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    ->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		    ->where('userId', $userId)
		    ->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
		    	->join('cities', 'properties.cityId', '=', 'cities.id')
		    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		    	->where('userId', $userId)
		    	->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('properties.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.number', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.listingType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.propertyId', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.listedBy', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.occupancyStatus', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.propertyLocation', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.status', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.adminStatus', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('cities.city', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyType.name', 'like', '%' . $searchValue . '%');

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
		    	->join('cities', 'properties.cityId', '=', 'cities.id')
		    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		    	->where('userId', $userId)
		    	->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('properties.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.number', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.listingType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.propertyId', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.listedBy', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.occupancyStatus', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.propertyLocation', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.status', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.adminStatus', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('cities.city', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyCategory.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('propertyType.name', 'like', '%' . $searchValue . '%');

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('properties.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;
			        $propertyId = $record->propertyId;


			        $editUrl = route('editroperty', $propertyId);
			        $viewUrl = route('propertyDetailPage', [$record->citySlug, $record->slug]);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">

									<div class="menu-item">
										<a target="_blank" title="Edit" href="'.$viewUrl.'" class="menu-link px-3">
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg>
										</a>
									</div>
									
									<div class="menu-item">
										<a target="_blank" title="Edit" href="'.$editUrl.'" class="menu-link px-3">
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1 0 32c0 8.8 7.2 16 16 16l32 0zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"/></svg>
										</a>
									</div>
									
									<div class="menu-item">
										<a title="Delete" href="javascript:void(0)" data-url="'.$singleDelUrl.'" onclick="deleteData(this)" data-id="'.$id.'" class="menu-link text-danger px-3">
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z"/></svg>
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

					if ($record->adminStatus == 'approved') {
						$adminStatus = '<div class="badge badge-success">Approved</div>';
					} else {
						$adminStatus = '<div class="badge badge-danger">Pending</div>';
					}

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"propertyId" => $record->propertyId,
			        	"title" => $record->title,
			        	"name" => $record->name,
			        	"number" => $record->number,
			        	"listingType" => ucwords($record->listingType),
			        	"cityId" => $record->city,
			        	"propertyCategory" => $record->propertyCategoryName,
			        	"propertyType" => $record->propertyTypeName,
			          	"status" => $status,
			          	"adminStatus" => $adminStatus,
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

	public function getPropertyLeads(Request $request) {
		if ($request->ajax()) {

			$userId = isUserLoggedIn('id');

			$draw = $request->get('draw');
			
		    $start = $request->get("start");
		    $rowperpage = $request->get("length"); // Rows display per page
		    $inputName = $request->get('field');

		    $singleDelUrl = route('deleteUserProperty');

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
		    $totalRecords = LeadModel::join('properties', 'properties.id', '=', 'leads.propertyId')
		    ->join('cities', 'properties.cityId', '=', 'cities.id')
		    ->where('properties.userId', $userId)
		    ->where('leads.enquiryType', 'property')
		    ->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = LeadModel::join('properties', 'properties.id', '=', 'leads.propertyId')
		    ->join('cities', 'properties.cityId', '=', 'cities.id')
		    ->where('properties.userId', $userId)
		    ->where('leads.enquiryType', 'property')
		    	->select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('leads.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.phone', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.enquiryType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('cities.city', 'like', '%' . $searchValue . '%');

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = LeadModel::join('properties', 'properties.id', '=', 'leads.propertyId')
		    ->join('cities', 'properties.cityId', '=', 'cities.id')
		    ->where('properties.userId', $userId)
		    ->where('leads.enquiryType', 'property')
		    ->select('leads.*', 'properties.title', 'properties.slug', 'cities.city', 'cities.slug as citySlug', 'properties.userId')
		    ->skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('leads.name', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('properties.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.email', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.phone', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('leads.enquiryType', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('cities.city', 'like', '%' . $searchValue . '%');

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	$records->orderBy('leads.id','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;
			        $propertyId = $record->propertyId;


			        $editUrl = route('editroperty', $propertyId);
			        $viewUrl = route('propertyDetailPage', [$record->citySlug, $record->slug]);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">

									<div class="menu-item">
										<a target="_blank" title="Edit" href="'.$viewUrl.'" class="menu-link px-3">
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg>
										</a>
									</div>

								</div>
							</div>
						</div>
					</td>';

					if ($record->enquiryType == 'property') {
						$status = '<div class="badge badge-success">Property</div>';
					} else {
						$status = '<div class="badge badge-danger">Project</div>';
					}

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"page" => $record->page,
			        	"name" => $record->name,
			        	"email" => $record->email,
			        	"phone" => $record->phone,
			        	"message" => $record->message,
			        	"date" => date('d-m-Y', strtotime($record->created_at)),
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

	public function login(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
			    'email' => 'required|email',
			    'password' => 'required|string|min:6',
			]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	$email = $request->post('email');
	        	$password = $request->post('password');

	        	//check the data
	        	$getUser = UserModel::where('email', $email)->first();

	        	if (!empty($getUser)) {

	        		if (Hash::check($request->post('password'), $getUser->password)) {

	        			if (!$getUser->status) {
	        				return response()->json([
								'status' => false,
								'error' => 'final',
								'msg' => 'Your account has been blocked.'
							]);
	        			}

	        			Session::put('user', [
				            'id' => $getUser->id,
				            'name' => $getUser->name,
				            'email' => $getUser->email
				        ]);

						return response()->json([
				            'status' => true,
				            'message' => 'You have logged in successfully',
				            'redirect' => route('userManageProperty')
				        ]);

	        		}

	        		return response()->json([
						'status' => false,
						'error' => 'final',
						'msg' => 'The password is incorrect.'
					]);
	        		
	        	}

	        	return response()->json([
					'status' => false,
					'error' => 'final',
					'msg' => 'The email or password may be incorrect.'
				]);
	        	
	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}

	public function register(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
				'name' => 'required|string|max:255',
			    'email' => 'required|email|unique:users,email',
			    'phone' => 'required|numeric',
			    'password' => 'required|string|min:6',
			    'confirmPassword' => 'required|same:password',
			    'userType' => 'required|in:owner,agent',
			]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	$otp = random_int(100000, 999999);
				$expiredAt = now()->addMinutes(5);

				// Hash the password
				$hashedPassword = Hash::make($request->post('password'));

				// Store OTP data in session
				Session::put('otp_data', [
				    'name' => $request->post('name'),
				    'email' => $request->post('email'),
				    'phone' => $request->post('phone'),
				    'password' => $hashedPassword,
				    'userType' => $request->post('userType'),
				    'otp' => $otp,
				    'expiredAt' => $expiredAt,
				    'resendCount' => 0
				]);

				// Return OTP in response for now
				return response()->json([
				    'status' => true,
				    'message' => 'OTP sent successfully',
				    'otp' => $otp
				]);
	        	
	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}

	public function validateOtp(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->all(), [
	            'otp' => 'required|array|size:6',
	            'otp.*' => 'required|numeric|digits:1'
	        ]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	$enteredOtp = implode('', $request->otp);

	        	$otpData = Session::get('otp_data');

	        	if (!$otpData) {
		            return response()->json([
		                'status' => false,
		                'error' => 'final',
		                'msg' => 'Session expired or invalid'
		            ]);
		        }

		        if (Carbon::now()->gt(Carbon::parse($otpData['expiredAt']))) {
		            return response()->json([
		                'status' => false,
		                'error' => 'final',
		                'msg' => 'OTP expired'
		            ]);
		        }

		        if ($enteredOtp != $otpData['otp']) {
		            return response()->json([
		                'status' => false,
		                'error' => 'final',
		                'msg' => 'Invalid OTP'
		            ]);
		        }

		        $user = new UserModel();
		        $user->name = $otpData['name'];
		        $user->email = $otpData['email'];
		        $user->phone = $otpData['phone'];
		        $user->userType = $otpData['userType'];
		        $user->password = $otpData['password']; // Hash password
		        $user->status = true;
		        $user->isVerified = true;
		        $user->save();

		        Session::put('user', [
		            'id' => $user->id,
		            'name' => $user->name,
		            'email' => $user->email
		        ]);

				return response()->json([
		            'status' => true,
		            'message' => 'Registration successful',
		            'redirect' => route('homePage')
		        ]);
	        	
	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}

	public function resendOtp(Request $request) {
	    if ($request->ajax()) {

	        $otpData = Session::get('otp_data');

	        if (!$otpData) {
	            return response()->json([
	                'status' => false,
	                'error' => 'final',
	                'msg' => 'Session expired or invalid'
	            ]);
	        }

	        // Check resend count
	        if (isset($otpData['resendCount']) && $otpData['resendCount'] >= 3) {
	            return response()->json([
	                'status' => false,
	                'error' => 'final',
	                'msg' => 'You have reached the maximum limit to resend the OTP.'
	            ]);
	        }

	        // Generate new OTP and expiry time
	        $otp = random_int(100000, 999999);
	        $expiredAt = now()->addMinutes(5);
	        $resendCount = isset($otpData['resendCount']) ? $otpData['resendCount'] + 1 : 1;

	        // Update session with new OTP and increment resend count
	        Session::put('otp_data', [
	            'name' => $otpData['name'],
	            'email' => $otpData['email'],
	            'phone' => $otpData['phone'],
	            'password' => $otpData['password'],
	            'userType' => $otpData['userType'],
	            'otp' => $otp,
	            'expiredAt' => $expiredAt,
	            'resendCount' => $resendCount
	        ]);

	        return response()->json([
	            'status' => true,
	            'msg' => 'OTP resent successfully',
	            'otp' => $otp,
	            'resendCount' => $resendCount,
	        ]);
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Something went wrong'
	    ]);
	}

	public function forgotPassword(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
			    'email' => 'required|email',
			]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	//check if user is already logged in
	        	$isUserLoggedIn = isUserLoggedIn();

	        	if ($isUserLoggedIn) {
	        		return response()->json([
						'status' => false,
						'error' => 'final',
						'msg' => 'You are already logged in'
					]);
	        	}

	        	$email = $request->post('email');

	        	//check the data
	        	$getUser = UserModel::where(['email' => $email, 'status' => true])->first();

	        	if (!empty($getUser)) {

	        		$token = Str::random(64);
    				$expiresAt = Carbon::now()->addMinutes(30);

    				$getUser->token = $token;
    				$getUser->tokenExpiry = $expiresAt;
    				$getUser->save();

	        		return response()->json([
			            'status' => true,
			            'msg' => 'We have emailed your password reset link!'			            
			        ]);
	        		
	        	}

	        	return response()->json([
					'status' => false,
					'error' => 'final',
					'msg' => 'The email is incorrect.'
				]);
	        	
	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}

	public function resetPassword(Request $request) {
	    if ($request->ajax()) {

	        // Validate form data
	        $validator = Validator::make($request->post(), [
	            'token' => 'required|string',
	            'password' => 'required|string|min:6',
	            'confirmPassword' => 'required|same:password',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }

	        // Prevent password reset if user is already logged in
	        if (isUserLoggedIn()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'final',
	                'msg' => 'You are already logged in.'
	            ]);
	        }

	        $token = $request->post('token');

	        // Check for user with valid token and status
	        $getUser = UserModel::where([
	            'token' => $token,
	            'status' => true
	        ])->first();

	        if ($getUser) {

	            // Check if token is expired
	            if (Carbon::parse($getUser->tokenExpiry)->isPast()) {
	                return response()->json([
	                    'status' => false,
	                    'error' => 'final',
	                    'msg' => 'The reset link has expired.'
	                ]);
	            }

	            // Reset password
	            $getUser->password = Hash::make($request->post('password'));
	            $getUser->token = null;
	            $getUser->tokenExpiry = null;
	            $getUser->save();

	            return response()->json([
	                'status' => true,
	                'msg' => 'Your password has been reset successfully.',
	                'redirect' => route('homePage')
	            ]);

	        }

	        return response()->json([
	            'status' => false,
	            'error' => 'final',
	            'msg' => 'The reset link is invalid or has expired.'
	        ]);
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function getPropertyCategoryList(Request $request) {
	    if ($request->ajax()) {

	        // Validate form data
	        $validator = Validator::make($request->post(), [
	            'listingType' => 'required|string|in:sale,rent',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }


	        $listingType = $request->post('listingType');
	        
	        $propertyCategoryList = PropertyCategoryModel::where(['listingType' => $listingType, 'status' => true])->orderBy('name')->get();

	        $options = '<option value="">Select Property Category</option>';

	        if ($propertyCategoryList->count()) {
	        	foreach ($propertyCategoryList as $propertyCategory) {
	        		$options .= '<option value="'.$propertyCategory->id.'">'.$propertyCategory->name.'</option>';
	        	}
	        }

	        return response()->json([
	            'status' => true,
	            'options' => $options
	        ]);
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function getPropertyTypeList(Request $request) {
	    if ($request->ajax()) {

	        // Validate form data
	        $validator = Validator::make($request->post(), [
	            'listingType' => 'required|string|in:sale,rent',
	            'propertyCategory' => 'required|numeric|exists:propertyCategory,id',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }


	        $listingType = $request->post('listingType');
	        $propertyCategory = $request->post('propertyCategory');
	        
	        $propertyTypeList = PropertyTypeModel::where(['listingType' => $listingType, 'propertyCategory' => $propertyCategory, 'status' => true])->orderBy('name')->get();

	        $options = '<option value="">Select Property Type</option>';

	        if ($propertyTypeList->count()) {
	        	foreach ($propertyTypeList as $propertyType) {
	        		$options .= '<option value="'.$propertyType->id.'">'.$propertyType->name.'</option>';
	        	}
	        }

	        return response()->json([
	            'status' => true,
	            'options' => $options
	        ]);
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function getNeighbourhood(Request $request) {
	    if ($request->ajax()) {

	        // Validate form data
	        $validator = Validator::make($request->post(), [	            
	            'city' => 'required|numeric|exists:cities,id',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }


	        $cityId = $request->post('city');
	        
	        $areaList = AreaModel::where(['cityId' => $cityId, 'status' => true])->orderBy('name')->get();

	        $options = '';

	        if ($areaList->count()) {
	        	foreach ($areaList as $area) {
	        		$options .= '<option value="'.$area->id.'">'.$area->name.'</option>';
	        	}
	        }

	        return response()->json([
	            'status' => true,
	            'options' => $options
	        ]);
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function addProperty(Request $request) {
		if ($request->ajax()) {

			$propertyCategory = $request->post('propertyCategory');
			$propertyCategoryName = PropertyCategoryModel::where(['id' => $propertyCategory, 'status' => true])->value('name');

			$rules = [
	            'listingType' => 'required|string|in:sale,rent',
	            'name' => 'required|string',
	            'email' => 'required|email',
	            'contact' => 'required|numeric|digits:10',
	            'emirates' => 'required|numeric',
	            'description' => 'required',
	            'propertyCategory' => 'required|numeric',
	            'propertyType' => 'sometimes|nullable|numeric',
	            // 'referenceid' => 'required',
	            'listedby' => 'required|in:landlord,agent,developer',
	            'occupancystatus' => 'required',
	            'neighbourhood' => 'required',
	            'area' => 'required|numeric',
	            'size' => 'required|numeric',
	            'price' => 'required|numeric',
	            'location' => 'required',
	            'communityfee' => 'sometimes|nullable',
	            'buyertransferfee' => 'sometimes|nullable',
	            'sellertransferfee' => 'sometimes|nullable',
	            'maintenancefee' => 'sometimes|nullable',

	            'status' => 'required|string|in:active,inactive',

	            'youtubeUrl' => 'sometimes|nullable|url',

	             // Image validations
			    'images' => 'required|array|min:1|max:15',
			    'images.*' => 'file|mimes:jpeg,jpg,png,webp',

			    'eid' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
				'titleDeed' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
				'passport' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
	        ];

	        if (strtolower($propertyCategoryName) !== 'land') {
	        	$rules['bedroom'] = 'required|numeric';
	        	$rules['bathrooms'] = 'required|numeric';
	        	$rules['furnished'] = 'required|in:yes,no';
	        	$rules['units'] = 'required|numeric';
	        }

	        // Validate form data
	        $validator = Validator::make($request->all(), $rules);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }

	        $cityId = $request->post('emirates');
	        $cityData = CityModel::where(['id' => $cityId, 'status' => true])->first();

	        if (empty($cityData)) {
	        	return response()->json([
			        'status' => false,
			        'error' => 'final',
			        'msg' => 'You cannot add the property in the selected emirate'
			    ]);
	        }

	        $propertyObj = [
	        	'userId' => isUserLoggedIn('id'),
	        	'name' => $request->post('name'),
	        	'email' => $request->post('email'),
	        	'number' => $request->post('contact'),
	        	'description' => $request->post('description'),
	        	'listingType' => $request->post('listingType'),
	        	'countryId' => $cityData->countryId,
	        	'stateId' => $cityData->stateId,
	        	'cityId' => $cityData->id,
	        	'propertyCategory' => $request->post('propertyCategory'),
	        	'propertyType' => $request->post('propertyType'),
	        	'bedrooms' => $request->post('bedroom'),
	        	'bathrooms' => $request->post('bathrooms'),
	        	'isFurnished' => $request->post('furnished') == 'yes'? true:false,
	        	// 'propertyReferenceId' => $request->post('referenceid'),
	        	'listedBy' => $request->post('listedby'),
	        	'occupancyStatus' => $request->post('occupancystatus'),
	        	'coveredArea' => $request->post('area'),
	        	'totalSize' => $request->post('size'),
	        	'units' => $request->post('units'),
	        	'price' => $request->post('price'),
	        	'propertyLocation' => $request->post('location'),
	        	'acf' => $request->post('communityfee'),
	        	'btf' => $request->post('buyertransferfee'),
	        	'stf' => $request->post('sellertransferfee'),
	        	'mf' => $request->post('maintenancefee'),
	        	'status' => $request->post('status'),
	        	'adminStatus' => 'pending',
	        ];

	        $inserted = PropertyModel::create($propertyObj);

	        if ($inserted) {
	        	
	        	$propertyId = $inserted->id;

	        	$folder = 'properties/' . $propertyId;
				// Storage::makeDirectory($folder);
				//Storage::disk('public')->makeDirectory($folder);
				File::makeDirectory(public_path($folder), $mode = 0777, true, true);

	        	if ($request->has('neighbourhood')) {
				    foreach ($request->post('neighbourhood') as $neighbourhoodId) {
				        PropertyNeighbourhoodModel::create([
				            'propertyId' => $propertyId,
				            'areaId' => $neighbourhoodId,
				        ]);
				    }
				}

				if ($request->has('amenities')) {
				    foreach ($request->post('amenities') as $amenityId) {
				        PropertyAmenityModel::create([
				            'propertyId' => $propertyId,
				            'amenityId' => $amenityId,
				        ]);
				    }
				}

				if ($request->hasFile('images')) {
				    foreach ($request->file('images') as $file) {
				        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
				        //$path = $file->storeAs($folder, $filename, 'public');
				        $file->move(public_path($folder), $filename);

				        PropertyDocsModel::create([
				            'propertyId' => $propertyId,
				            'document' => 'image',
				            'name' => $file->getClientOriginalName(),
				            'path' => $folder.'/'.$filename,
				        ]);
				    }
				}

				$singleDocs = ['eid', 'passport', 'titleDeed'];

				foreach ($singleDocs as $docField) {
				    if ($request->hasFile($docField)) {
				        $file = $request->file($docField);
				        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
				        //$path = $file->storeAs($folder, $filename, 'public');
				        $file->move(public_path($folder), $filename);

				        PropertyDocsModel::create([
				            'propertyId' => $propertyId,
				            'document' => $docField,
				            'name' => $file->getClientOriginalName(),
				            // 'path' => $path,
				            'path' => $folder.'/'.$filename,
				        ]);
				    }
				}

				if ($request->filled('youtubeUrl')) {
				    PropertyDocsModel::create([
				        'propertyId' => $propertyId,
				        'document' => 'youtubeUrl',
				        'name' => null,
				        'path' => $request->post('youtubeUrl'),
				    ]);
				}

				return response()->json([
			        'status' => true,
			        'msg' => 'The property has been added.',
			    ]);

	        }

	        return response()->json([
		        'status' => false,
		        'error' => 'final',
		        'msg' => 'Something went wrong.'
		    ]);
	        
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function editProperty($propertyId) {
				
		$userId = isUserLoggedIn('id');
		$getProperty = PropertyModel::where(['userId' => $userId, 'propertyId' => $propertyId])->first();

		if (!empty($getProperty)) {
			
			
			$countryId = $getProperty->countryId;
			$listingType = $getProperty->listingType;
			$propertyCategoryId = $getProperty->propertyCategory;

			$amenities = AmenityModel::where('isActive', true)->get();
			$cities = CityModel::where(['countryId' => $countryId, 'status' => true])->orderBy('city')->get();
			$propertyTypes = PropertyTypeModel::where(['status' => true, 'listingType' => $listingType, 'propertyCategory' => $propertyCategoryId])->orderBy('name')->get();
			$propertyCategoryList = PropertyCategoryModel::where(['listingType' => $listingType, 'status' => true])->orderBy('name')->get();
			$neighbourhoodList = AreaModel::where(['cityId' => $getProperty->cityId, 'status' => true])->orderBy('name')->get();

			$selNeighbourhoodList = PropertyNeighbourhoodModel::where('propertyId', $getProperty->id)->pluck('areaId')->toArray();
			$selAmenityList = PropertyAmenityModel::where(['propertyId' => $getProperty->id])->pluck('amenityId')->toArray();

			$propertyImages = PropertyDocsModel::where(['propertyId' => $getProperty->id, 'document' => 'image'])->get();
			$youtubeUrl = PropertyDocsModel::where(['propertyId' => $getProperty->id, 'document' => 'youtubeUrl'])->value('path');
			$eid = PropertyDocsModel::where(['propertyId' => $getProperty->id, 'document' => 'eid'])->first();
			$passport = PropertyDocsModel::where(['propertyId' => $getProperty->id, 'document' => 'passport'])->first();
			$titleDeed = PropertyDocsModel::where(['propertyId' => $getProperty->id, 'document' => 'titleDeed'])->first();

			$data = [
				'title' => 'Property',
				'amenities' => $amenities,
				'cities' => $cities,
				'propertyTypes' => $propertyTypes,
				'editor' => true,
				'propertyCategoryList' => $propertyCategoryList,
				'neighbourhoodList' => $neighbourhoodList,
				'property' => $getProperty,
				'selNeighbourhoodList' => $selNeighbourhoodList,
				'selAmenityList' => $selAmenityList,
				
				'propertyImages' => $propertyImages,
				'eid' => $eid,
				'passport' => $passport,
				'titleDeed' => $titleDeed,
				'youtubeUrl' => $youtubeUrl,
			];

			return view('frontend/editPropertyPage', $data);

		}

		return redirect(route('userDashboard'));
	}

	public function updateProperty(Request $request) {
		if ($request->ajax()) {

			$propertyCategory = $request->post('propertyCategory');
			$propertyCategoryName = PropertyCategoryModel::where(['id' => $propertyCategory, 'status' => true])->value('name');

			$rules = [
				'id' => 'required|numeric',
	            'listingType' => 'required|string|in:sale,rent',
	            'name' => 'required|string',
	            'email' => 'required|email',
	            'contact' => 'required|numeric|digits:10',
	            'emirates' => 'required|numeric',
	            'description' => 'required',
	            'propertyCategory' => 'required|numeric',
	            'propertyType' => 'sometimes|nullable|numeric',
	            // 'referenceid' => 'required',
	            'listedby' => 'required|in:landlord,agent,developer',
	            'occupancystatus' => 'required',
	            'neighbourhood' => 'required',
	            'area' => 'required|numeric',
	            'size' => 'required|numeric',
	            'price' => 'required|numeric',
	            'location' => 'required',
	            'communityfee' => 'sometimes|nullable',
	            'buyertransferfee' => 'sometimes|nullable',
	            'sellertransferfee' => 'sometimes|nullable',
	            'maintenancefee' => 'sometimes|nullable',

	            'status' => 'required|string|in:active,inactive',

	            'youtubeUrl' => 'sometimes|nullable|url',

	             // Image validations
			    'images' => 'sometimes|nullable|array|min:1|max:15',
			    'images.*' => 'file|mimes:jpeg,jpg,png,webp',

			    'eid' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
				'titleDeed' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
				'passport' => 'nullable|file|mimes:jpeg,jpg,png,pdf',
	        ];

	        if (strtolower($propertyCategoryName) !== 'land') {
	        	$rules['bedroom'] = 'required|numeric';
	        	$rules['bathrooms'] = 'required|numeric';
	        	$rules['furnished'] = 'required|in:yes,no';
	        	$rules['units'] = 'required|numeric';
	        }

	        // Validate form data
	        $validator = Validator::make($request->all(), $rules);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => false,
	                'error' => 'field',
	                'errors' => $validator->errors()->getMessages(),
	                'msg' => 'Validation failed'
	            ]);
	        }

	        $cityId = $request->post('emirates');
	        $cityData = CityModel::where(['id' => $cityId, 'status' => true])->first();

	        if (empty($cityData)) {
	        	return response()->json([
			        'status' => false,
			        'error' => 'final',
			        'msg' => 'You cannot add the property in the selected emirate'
			    ]);
	        }

	        //check the property id
	        $userId = isUserLoggedIn('id');
	        $propertyId = $request->post('id');

	        $property = PropertyModel::where(['id' => $propertyId, 'userId' => $userId])->first();

	        if (!$property) {
	        	return response()->json([
			        'status' => false,
			        'error' => 'final',
			        'msg' => 'Something went wrong'
			    ]);
	        }

	        $propertyObj = [
	        	'userId' => $userId,
	        	'name' => $request->post('name'),
	        	'email' => $request->post('email'),
	        	'number' => $request->post('contact'),
	        	'description' => $request->post('description'),
	        	'listingType' => $request->post('listingType'),
	        	'countryId' => $cityData->countryId,
	        	'stateId' => $cityData->stateId,
	        	'cityId' => $cityData->id,
	        	'propertyCategory' => $request->post('propertyCategory'),
	        	'propertyType' => $request->post('propertyType'),
	        	'bedrooms' => $request->post('bedroom'),
	        	'bathrooms' => $request->post('bathrooms'),
	        	'isFurnished' => $request->post('furnished') == 'yes'? true:false,
	        	'listedBy' => $request->post('listedby'),
	        	'occupancyStatus' => $request->post('occupancystatus'),
	        	'coveredArea' => $request->post('area'),
	        	'totalSize' => $request->post('size'),
	        	'units' => $request->post('units'),
	        	'price' => $request->post('price'),
	        	'propertyLocation' => $request->post('location'),
	        	'acf' => $request->post('communityfee'),
	        	'btf' => $request->post('buyertransferfee'),
	        	'stf' => $request->post('sellertransferfee'),
	        	'mf' => $request->post('maintenancefee'),
	        	'status' => $request->post('status'),
	        ];

	        $isUpdated = $property->update($propertyObj);

	        if ($isUpdated) {

	        	//$folder = 'uploads/properties/' . $propertyId;
				// Storage::makeDirectory($folder);
				//Storage::disk('public')->makeDirectory($folder);

				$folder = 'properties/' . $propertyId;
				File::makeDirectory(public_path($folder), $mode = 0777, true, true);


	        	PropertyNeighbourhoodModel::where('propertyId', $propertyId)->delete();
				if ($request->has('neighbourhood')) {
				    foreach ($request->post('neighbourhood') as $neighbourhoodId) {
				        PropertyNeighbourhoodModel::create([
				            'propertyId' => $propertyId,
				            'areaId' => $neighbourhoodId,
				        ]);
				    }
				}

				PropertyAmenityModel::where('propertyId', $propertyId)->delete();
				if ($request->has('amenities')) {
				    foreach ($request->post('amenities') as $amenityId) {
				        PropertyAmenityModel::create([
				            'propertyId' => $propertyId,
				            'amenityId' => $amenityId,
				        ]);
				    }
				}

				if ($request->hasFile('images')) {
				    foreach ($request->file('images') as $file) {
				        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
				        //$path = $file->storeAs($folder, $filename, 'public');
				        $file->move(public_path($folder), $filename);

				        PropertyDocsModel::create([
				            'propertyId' => $propertyId,
				            'document' => 'image',
				            'name' => $file->getClientOriginalName(),
				            'path' => $folder.'/'.$filename,
				        ]);
				    }
				}

				$singleDocs = ['eid', 'passport', 'titleDeed'];

				foreach ($singleDocs as $docField) {
				    if ($request->hasFile($docField)) {

				    	$existingDoc = PropertyDocsModel::where([
				            'propertyId' => $propertyId,
				            'document' => $docField,
				        ])->first();

				        if ($existingDoc) {
				            // Delete the existing file if exists
				            // if (Storage::disk('public')->exists($existingDoc->path)) {
				            //     Storage::disk('public')->delete($existingDoc->path);
				            // }

				        	$oldPath = public_path($existingDoc->path);
				            if (File::exists($oldPath)) {
								File::delete($oldPath);
							}

				            // Delete the existing record
				            $existingDoc->delete();
				        }

				        $file = $request->file($docField);
				        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
				        //$path = $file->storeAs($folder, $filename, 'public');
				        $file->move(public_path($folder), $filename);

				        PropertyDocsModel::create([
				            'propertyId' => $propertyId,
				            'document' => $docField,
				            'name' => $file->getClientOriginalName(),
				            'path' => $folder.'/'.$filename,
				        ]);
				    }
				}

				if ($request->filled('youtubeUrl')) {
				    PropertyDocsModel::where(['propertyId' => $propertyId, 'document' => 'youtubeUrl'])->delete();

				    PropertyDocsModel::create([
				        'propertyId' => $propertyId,
				        'document' => 'youtubeUrl',
				        'name' => null,
				        'path' => $request->post('youtubeUrl'),
				    ]);
				}

				return response()->json([
			        'status' => true,
			        'msg' => 'The property has been updated.',
			    ]);

	        }

	        return response()->json([
		        'status' => false,
		        'error' => 'final',
		        'msg' => 'Something went wrong.'
		    ]);
	        
	    }

	    return response()->json([
	        'status' => false,
	        'error' => 'final',
	        'msg' => 'Invalid request type.'
	    ]);
	}

	public function deleteProperty(Request $request) {
		if ($request->ajax()) {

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

	        	$propertyId = $request->post('id');
	        	$userId = isUserLoggedIn('id');

	        	//check if data exist
	        	$getData = PropertyModel::where(['id' => $propertyId, 'userId' => $userId])->first();	        	
	        	
	        	if (!empty($getData)) {

					$docs = PropertyDocsModel::where('document', '!=', 'youtubeUrl')->where('propertyId', $propertyId)->get();

					if ($docs->count()) {
						foreach ($docs as $doc) {
						    // if (Storage::exists($doc->path)) {						    	
						    //     Storage::delete($doc->path);
						    // }

							$oldPath = public_path($doc->path);
							if (File::exists($oldPath)) {
								File::delete($oldPath);
							}

						}

						//$folder = 'properties/' . $propertyId;
						// if (Storage::exists($folder)) {
						//     Storage::deleteDirectory($folder);
						// }

						$folderPath = public_path('properties/' . $propertyId);

						if (File::exists($folderPath)) {
						    File::deleteDirectory($folderPath);
						}

					}

					// Finally, delete the records from DB
					PropertyDocsModel::where('propertyId', $propertyId)->delete();
					PropertyNeighbourhoodModel::where('propertyId', $propertyId)->delete();
					PropertyAmenityModel::where('propertyId', $propertyId)->delete();
					$isDeleted = PropertyModel::where('id', $propertyId)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'Property has been deleted successfully.'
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

	public function deletePropertyDocument(Request $request) {
		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
	            'id' => 'required|numeric',
	            'propertyId' => 'required|numeric',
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

	        	$docId = $request->post('id');
	        	$propertyId = $request->post('propertyId');
	        	$userId = isUserLoggedIn('id');

	        	//check if data exist
	        	$getData = PropertyModel::where(['id' => $propertyId, 'userId' => $userId])->first();       	
	        	
	        	if (!empty($getData)) {

					$doc = PropertyDocsModel::where(['id' => $docId, 'propertyId' => $propertyId])->first();

					if ($doc->document == 'image') {
						//count total images as user cannot delete all images
						$count = PropertyDocsModel::where(['propertyId' => $propertyId, 'document' => 'image'])->count();

						if ($count < 2) {
							return response()->json([
								'status' => false,	
								'error' => 'final',					
								'msg' => 'You cannot delete all images.'
							]);
						}
					}

					if (!empty($doc)) {
						// if (Storage::disk('public')->exists($doc->path)) {
						//     Storage::disk('public')->delete($doc->path);
						// }

						$oldPath = public_path($doc->path);
						if (File::exists($oldPath)) {
							File::delete($oldPath);
						}
					}

					// Finally, delete the records from DB
					$isDeleted = PropertyDocsModel::where(['id' => $docId, 'propertyId' => $propertyId])->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'status' => true,
							'msg' => 'The property media has been deleted successfully.'
						);
        			} else {
        				$this->status = array(
							'status' => true,
							'error' => 'final',
							'msg' => 'Something went wrong.'
						);
        			}

	        	} else {
	        		$this->status = array(
						'status' => true,
						'error' => 'final',
						'msg' => 'Something went wrong'
					);
	        	}
	        }

		} else {
			$this->status = array(
				'status' => true,
				'error' => 'final',
				'msg' => 'Something went wrong'
			);
		}

		echo json_encode($this->status);
	}

	public function updateProfile(Request $request) {
		
		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
	            'name' => 'required',
	            'phoneNumber' => 'sometimes|nullable|numeric',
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

	        	$userId = isUserLoggedIn('id');
	        	
	        	$cond = [['id', $userId]];

	        	$getUser = UserModel::where($cond)->first();

	        	if (!empty($getUser)) {

	        		$getUser->name = $request->post('name');
	        		$getUser->phone = $request->post('phoneNumber');	        		
	        		$isUpdated = $getUser->save();

	        		if ($isUpdated) {
	        			$this->status = array(
							'error' => false,
							'msg' => 'The profile details has been updated.'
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
						'msg' => 'It appears your account could be inactive.'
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

		return response($this->status);

	}

	public function updateEmail(Request $request) {
		
		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
	            'emailAddress' => 'required|email|unique:users,email',
	            'confirmEmailPassword' => 'required',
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

	        	$userId = isUserLoggedIn('id');
	        	
	        	$cond = [
	        		['id', $userId],
	        	];

	        	$getUser = UserModel::where($cond)->first();

	        	if (!empty($getUser)) {

	        		//check if password match
	        		if (Hash::check($request->post('confirmEmailPassword'), $getUser->password)) {

	        			$getUser->email = $request->post('emailAddress');
		        		$isUpdated = $getUser->save();

		        		if ($isUpdated) {
		        			$this->status = array(
								'error' => false,
								'msg' => 'The email address has been updated.'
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
							'msg' => 'The password you provided is incorrect.'
						);

	        		}

	        	} else {
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'It appears your account could be inactive.'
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

		return response($this->status);

	}

	public function updatePassword(Request $request) {
		
		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
	            'currentPassword' => 'required|min:6',
	            'newPassword' => 'required|min:6',
	            'confirmPassword' => 'required|min:6|same:newPassword',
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

	        	$userId = isUserLoggedIn('id');
	        	
	        	$cond = [
	        		['id', $userId],	        		
	        	];

	        	$getUser = UserModel::where($cond)->first();

	        	if (!empty($getUser)) {

	        		//check if password match
	        		if (Hash::check($request->post('currentPassword'), $getUser->password)) {

	        			$getUser->password = Hash::make($request->post('confirmPassword'));
		        		$isUpdated = $getUser->save();

		        		if ($isUpdated) {
		        			$this->status = array(
								'error' => false,
								'msg' => 'The password has been updated successfully.'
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
							'msg' => 'The password you provided is incorrect.'
						);

	        		}

	        	} else {
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'It appears your account could be inactive.'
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

		return response($this->status);

	}

	public function logout() {
		// Session::forget('adminTwoFactorSess');
		Session::forget('user');
		return redirect(route('homePage'));
	}

}