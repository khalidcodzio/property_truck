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
use Illuminate\Support\Facades\Storage;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\PropertyModel;
use App\Models\PropertyCategoryModel;
use App\Models\PropertyTypeModel;
use App\Models\PropertyDocsModel;
use App\Models\PropertyNeighbourhoodModel;
use App\Models\PropertyAmenityModel;
use App\Models\UserModel;
use App\Models\AdminModel;

class Property extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'property')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Property',
			'pageTitle' => 'Property',
			'menu' => 'property',
		);

		return view('admin/property/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'property')){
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

		    $singleDelUrl = route('adminDeleteProperty');

		    //get type
		    $columnIndex_arr = $request->get('order');
		    $columnName_arr = $request->get('columns');
		    $order_arr = $request->get('order');
		    $search_arr = $request->get('search');

		    $filterFrom = $request->get('filterFrom');
	        $filterTo = $request->get('filterTo');
	        $filterStatus = $request->get('filterStatus');
	        $filterApproval = $request->get('filterApproval');

		    $columnIndex = isset($columnIndex_arr[0]['column'])? $columnIndex_arr[0]['column']:''; // Column index
		    $columnName = !empty($columnIndex)? $columnName_arr[$columnIndex]['data']:''; // Column name
		    $columnSortOrder = !empty($order_arr)? $order_arr[0]['dir']:''; // asc or desc
		    $searchValue = $search_arr['value']; // Search value

		    // Total records
		    $totalRecords = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		    ->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    ->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')		    
		    ->select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
		    	->join('cities', 'properties.cityId', '=', 'cities.id')
		    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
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

			// Apply filters
		    if (!empty($filterFrom)) {
		        $totalRecordswithFilter->whereDate('properties.created_at', '>=', $filterFrom);
		    }
		    if (!empty($filterTo)) {
		        $totalRecordswithFilter->whereDate('properties.created_at', '<=', $filterTo);
		    }
		    if (!empty($filterStatus)) {
		        $totalRecordswithFilter->where('properties.status', $filterStatus);
		    }
		    if (!empty($filterApproval)) {
		        $totalRecordswithFilter->where('properties.adminStatus', $filterApproval);
		    }

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = PropertyModel::select('properties.*', 'cities.city', 'cities.slug as citySlug', 'propertyCategory.name as propertyCategoryName', 'propertyType.name as propertyTypeName')
		    	->join('cities', 'properties.cityId', '=', 'cities.id')
		    	->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    	->leftJoin('propertyType', 'properties.propertyType', '=', 'propertyType.id')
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

			// Apply filters
		    if (!empty($filterFrom)) {
		        $records->whereDate('properties.created_at', '>=', $filterFrom);
		    }
		    if (!empty($filterTo)) {
		        $records->whereDate('properties.created_at', '<=', $filterTo);
		    }
		    if (!empty($filterStatus)) {
		        $records->where('properties.status', $filterStatus);
		    }
		    if (!empty($filterApproval)) {
		        $records->where('properties.adminStatus', $filterApproval);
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


			        $editUrl = route('adminEditProperty', $id);
			        $viewUrl = route('adminViewProperty', $id);
			        $viewPropertyUrl = route('propertyDetailPage', [$record->citySlug, $record->slug]);

			        $checkbox = '<div onclick="checkCheckbox(this)" class="form-check form-check-sm form-check-custom form-check-solid">
							<input name="delete[]" data-kt-check-target="#media .single-check-input" class="form-check-input" type="checkbox" value="'.$id.'" />
						</div>';

					$action = '
			          	<td class="text-end" data-kt-filemanager-table="action_dropdown">
						<div class="d-flex justify-content-end">
							<div class="ms-2">
								<div class="menu menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4" data-kt-menu="true">

									<div class="menu-item">
										<a target="_blank" title="View Property" href="'.$viewPropertyUrl.'" class="menu-link px-3">
											<span class="menu-icon"><i class="ki-outline ki-question fs-2"></i></span>
										</a>
									</div>

									<div class="menu-item">
										<a target="_blank" title="View" href="'.$viewUrl.'" class="menu-link px-3">
											<span class="menu-icon"><i class="ki-outline ki-eye fs-2"></i></span>
										</a>
									</div>
									
									<div class="menu-item">
										<a target="_blank" title="Edit" href="'.$editUrl.'" class="menu-link px-3">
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

					// if ($record->status == 'active') {
					// 	$status = '<div class="badge badge-success">Active</div>';
					// } else {
					// 	$status = '<div class="badge badge-danger">Inactive</div>';
					// }

					// if ($record->adminStatus == 'approved') {
					// 	$adminStatus = '<div class="badge badge-success">Approved</div>';
					// } else {
					// 	$adminStatus = '<div class="badge badge-danger">Pending</div>';
					// }

					$status = '
						<select onChange="changeAdminStatus(this)" class="form-control" data-id="' . $id . '" data-action="' . route('adminDoUpdatePropertyStatus') . '">
							<option value="active" ' . ($record->status == "active" ? "selected" : "") . '>Active</option>
							<option value="inactive" ' . ($record->status == "inactive" ? "selected" : "") . '>Inactive</option>
						</select>
					';

					$adminStatus = '
						<select onChange="changeAdminStatus(this)" class="form-control" data-id="' . $id . '" data-action="' . route('adminDoUpdatePropertyAdminStatus') . '">
							<option value="approved" ' . ($record->adminStatus == "approved" ? "selected" : "") . '>Approved</option>
							<option value="pending" ' . ($record->adminStatus == "pending" ? "selected" : "") . '>Pending</option>
							<option value="reject" ' . ($record->adminStatus == "reject" ? "selected" : "") . '>Reject</option>
						</select>
					';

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

	public function add(Request $request) {

		if (!can('create', 'property')){
			return redirect(route('adminPropertyCategory'));
		}

		$data = array(
			'title' => 'Property',
			'pageTitle' => 'Property',
			'menu' => 'property',
			'allowMedia' => false,
			'editor' => false,
		);

		return view('admin/property/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'property')){
			return redirect(route('adminProperty'));
		}

		$property = PropertyModel::where(['id' => $id])->first();

		if (empty($property)) {
			return redirect(route('adminProperty'));
		}

		$user = UserModel::where(['id' => $property->userId])->first();

		if (empty($user)) {
			return redirect(route('adminProperty'));
		}

		Session::put('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ]);        

        return redirect(route('editroperty', $property->propertyId));

	}

	public function view($id) {

		if (!can('read', 'property')){
			return redirect(route('adminProperty'));
		}

		//$getData = PropertyModel::where(['id' => $id])->first();

		$getData = PropertyModel::with(['country', 'state', 'city', 'category', 'type'])
	    ->where('id', $id)
	    ->first();

		if (empty($getData)) {
			return redirect(route('adminProperty'));
		}

		$propertyAmenityList = PropertyAmenityModel::with(['amenity'])
		->where('propertyId', $getData->id)->get();

		$propertyNeighbourhoodList = PropertyNeighbourhoodModel::with(['neighbourhood'])
		->where('propertyId', $getData->id)->get();

		$propertyImages = PropertyDocsModel::where(['propertyId' => $getData->id, 'document' => 'image'])->get();
		$youtubeUrl = PropertyDocsModel::where(['propertyId' => $getData->id, 'document' => 'youtubeUrl'])->value('path');
		$eid = PropertyDocsModel::where(['propertyId' => $getData->id, 'document' => 'eid'])->value('path');
		$passport = PropertyDocsModel::where(['propertyId' => $getData->id, 'document' => 'passport'])->value('path');
		$titleDeed = PropertyDocsModel::where(['propertyId' => $getData->id, 'document' => 'titleDeed'])->value('path');

		$data = array(
			'title' => 'Property',
			'pageTitle' => 'Property',
			'menu' => 'property',
			'allowMedia' => false,
			'editor' => false,
			'property' => $getData,
			'propertyAmenityList' => $propertyAmenityList,
			'propertyNeighbourhoodList' => $propertyNeighbourhoodList,
			'propertyImages' => $propertyImages,
			'youtubeUrl' => $youtubeUrl,
			'eid' => $eid,
			'passport' => $passport,
			'titleDeed' => $titleDeed,
		);

		return view('admin/property/view', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'property')){
				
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
	            // 'slug' => 'required|unique:property,slug',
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

			if (!can('update', 'property')){
				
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
	            'slug' => 'required|unique:properties,slug,'.$id,
	            'adminStatus' => 'required|in:approved,pending,reject',
	            'statusRemark' => 'sometimes|nullable',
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

	        	$getProperty = PropertyModel::where(['id' => $id])->first();
	        	
	        	if (empty($getProperty)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$inputSlug = $request->post('slug');
				$generatedSlug = Str::slug($inputSlug) . '-' . $getProperty->propertyId;				

				// Check if the slug already exists (excluding current record)
				$isExist = PropertyModel::where('slug', $generatedSlug)
				    ->where('id', '!=', $id)
				    ->exists();

				if ($isExist) {
				    return response()->json([
				        'error' => true,
				        'eType' => 'final',
				        'msg' => 'The slug is already in use'
				    ]);
				}

	        	$getProperty->title = $request->post('title');
	        	$getProperty->slug = $generatedSlug;
	        	$getProperty->adminStatus = $request->post('adminStatus');
	        	$getProperty->statusRemark = $request->post('statusRemark');
	        	$isUpdated = $getProperty->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Property has been updated successfully.'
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

	public function doUpdateStatus(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'property')){
				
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
	            'status' => 'required|in:active,inactive',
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

	        	$getProperty = PropertyModel::where(['id' => $id])->first();
	        	
	        	if (empty($getProperty)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getProperty->status = $request->post('status');
	        	$isUpdated = $getProperty->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Property status has been updated successfully.'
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

	public function doUpdateAdminStatus(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'property')){
				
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
	            'status' => 'required|in:approved,pending,reject',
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

	        	$getProperty = PropertyModel::where(['id' => $id])->first();
	        	
	        	if (empty($getProperty)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$getProperty->adminStatus = $request->post('status');
	        	$isUpdated = $getProperty->save();

	        	if ($isUpdated) {
    				
    				$this->status = array(
						'error' => false,								
						'msg' => 'Property status has been updated successfully.'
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

			if (!can('delete', 'property')){
				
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

	        	$propertyId = $request->post('id');

	        	//check if data exist
	        	$getData = PropertyModel::where('id', '=', $propertyId)->first();	        	
	        	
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

						// $folder = 'uploads/properties/' . $propertyId;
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
							'msg' => 'The property has been deleted successfully.'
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
			if (!can('delete', 'property')){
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
	        	$getData = PropertyModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		$docs = PropertyDocsModel::whereIn('propertyId', $ids)
	        		->where('document', '!=', 'youtubeUrl')
	        		->get();

	        		if ($docs->count()) {
						// foreach ($docs as $doc) {
						//     if (Storage::exists($doc->path)) {						    	
						//         Storage::delete($doc->path);
						//     }
						// }

						// $folder = 'uploads/properties/' . $propertyId;
						// if (Storage::exists($folder)) {
						//     Storage::deleteDirectory($folder);
						// }

	        			foreach ($docs as $doc) {
							$oldPath = public_path($doc->path);
							if (File::exists($oldPath)) {
								File::delete($oldPath);
							}
						}

						foreach ($docs as $doc) {
							$folderPath = public_path('properties/' . $doc->propertyId);
							if (File::exists($folderPath)) {
							    File::deleteDirectory($folderPath);
							}
						}

					}

					PropertyDocsModel::whereIn('propertyId', $ids)->delete();
					PropertyNeighbourhoodModel::whereIn('propertyId', $ids)->delete();
					PropertyAmenityModel::whereIn('propertyId', $ids)->delete();
					$isDeleted = PropertyModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'The property has been deleted successfully.'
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