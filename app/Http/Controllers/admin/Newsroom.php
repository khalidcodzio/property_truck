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

use App\Models\NewsroomModel;
use App\Models\AdminModel;

class Newsroom extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'newsroom')){
			return redirect(route('adminDashboard'));
		}

		$data = array(
			'title' => 'Newsroom',
			'pageTitle' => 'Newsroom',
			'menu' => 'newsroom',
		);

		return view('admin/newsroom/index', $data);

	}

	public function get(Request $request) {
		if ($request->ajax()) {

			$draw = $request->get('draw');

			if (!can('read', 'newsroom')){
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

		    $singleDelUrl = route('adminDeleteNewsroom');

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
		    $totalRecords = NewsroomModel::select('count(*) as allcount');
		    $totalRecords = $totalRecords->count();

		    $totalRecordswithFilter = NewsroomModel::select('count(*) as allcount');

		    // if (!empty($searchValue)) {
		    // 	$totalRecordswithFilter->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $totalRecordswithFilter->where(function ($query) use ($searchValue) {

			        $query->where('newsroom.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.shortDescription', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.date', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('newsroom.isActive', 'like', '%1%');
			        	$query->orWhere('newsroom.homepage', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('newsroom.isActive', 'like', '%0%');
			        	$query->orWhere('newsroom.homepage', 'like', '%0%');
			        }

			    });
			}

		    $totalRecordswithFilter = $totalRecordswithFilter->count();

		     // Fetch records
		    $records = NewsroomModel::skip($start)->take($rowperpage);

		    // if (!empty($searchValue)) {
		    // 	$records->where('admins.name', 'like', '%' .$searchValue . '%');
		    // }

		    if (!empty($searchValue)) {
			    $records->where(function ($query) use ($searchValue) {
			        
			        $query->where('newsroom.title', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.slug', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.description', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.shortDescription', 'like', '%' . $searchValue . '%')
			        	  ->orWhere('newsroom.date', 'like', '%' . $searchValue . '%');

			        if (strtolower($searchValue) == 'active' || strtolower($searchValue) == 'yes') {
			        	$query->orWhere('newsroom.isActive', 'like', '%1%');
			        	$query->orWhere('newsroom.homepage', 'like', '%1%');
			        } elseif (strtolower($searchValue) == 'inactive') {
			        	$query->orWhere('newsroom.isActive', 'like', '%0%');
			        	$query->orWhere('newsroom.homepage', 'like', '%0%');
			        }

			    });
			}

		    if (!empty($columnName) && !empty($columnSortOrder)) {
		    	$records->orderBy($columnName, $columnSortOrder);
		    } elseif (!empty($columnName)) {
		    	$records->orderBy($columnName, 'desc');	
		    } else {
		    	//$records->orderBy('newsroom.id','desc');
		    	$records->orderBy('newsroom.date','desc');
		    }

		    $records = $records->get();

		    $data_arr = array();
		     
		    if (!empty($records)) {
		    	foreach($records as $record){
			        $id = $record->id;

			        $editUrl = route('adminEditNewsroom', $id);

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

					if ($record->homepage) {
						$homepage = '<div class="badge badge-success">Yes</div>';
					} else {
						$homepage = '<div class="badge badge-danger">No</div>';
					}

					$thumbnailImg = '<img style="width:50px" src="'.getImg($record->thumbnail).'" />';

			        $data_arr[] = array(
			        	"checkbox" => $checkbox,
			        	"thumbnail" => $thumbnailImg,
			          	"title" => $record->title,
			          	"date" => date('d-m-Y', strtotime($record->date)),
			          	"status" => $status,
			          	"homepage" => $homepage,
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

		if (!can('create', 'newsroom')){
			return redirect(route('adminNewsroom'));
		}

		$data = array(
			'title' => 'Newsroom',
			'pageTitle' => 'Newsroom',
			'menu' => 'newsroom',
			'allowMedia' => true,
			'editor' => true,
		);

		return view('admin/newsroom/add', $data);
	}
	
	public function edit($id) {

		if (!can('update', 'newsroom')){
			return redirect(route('adminNewsroom'));
		}

		$getData = NewsroomModel::where(['id' => $id])->first();

		if (empty($getData)) {
			return redirect(route('adminNewsroom'));
		}

		$defImage = asset('public/backend/media/svg/avatars/blank.svg');

		$data = array(
			'title' => 'Newsroom',
			'pageTitle' => 'Newsroom',
			'menu' => 'newsroom',
			'allowMedia' => true,
			'editor' => true,
			'news' => $getData,
			'thumbnailImg' => getImg($getData->thumbnail),
			'bannerImage' => $getData->bannerImage? getImg($getData->bannerImage) : $defImage,
			'pinImage' => $getData->pinImage? getImg($getData->pinImage) : $defImage,
			'metaData' => getMetaData('newsroom', $getData->id),
		);

		return view('admin/newsroom/edit', $data);

	}

	public function doAdd(Request $request) {
		if ($request->ajax()) {

			if (!can('create', 'newsroom')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'title' => 'required',
	            'slug' => 'required|unique:newsroom,slug',
	            'shortDescription' => 'required',
	            'description' => 'sometimes|nullable',
	            'link' => 'sometimes|nullable|url:http,https',
	            'status' => 'required|numeric|in:0,1',
	            'homepage' => 'required|numeric|in:0,1',
	            'thumbnailImg' => 'required|numeric',
	            'bannerImage' => 'sometimes|nullable|numeric',
	            'pinImage' => 'sometimes|nullable|numeric',
	            'date' => 'required',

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
	        		'title' => $request->post('title'),
	        		'slug' => Str::slug($request->post('slug')),
	        		'shortDescription' => $request->post('shortDescription'),
	        		'description' => $request->post('description'),
	        		'thumbnail' => $request->post('thumbnailImg'),
	        		'isActive' => $request->post('status'),
	        		'homepage' => $request->post('homepage'),
	        		'pinImage' => $request->post('pinImage'),
	        		'bannerImage' => $request->post('bannerImage'),
	        		'link' => $request->post('link'),
	        		'date' => $request->post('date'),
	        	];

	        	$isAdded = NewsroomModel::create($obj);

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
						'msg' => 'The news has been added successfully.'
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

			if (!can('update', 'newsroom')){
				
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
	            'slug' => 'required|unique:newsroom,slug,'.$id,
	            'shortDescription' => 'required',
	            'description' => 'sometimes|nullable',
	            'status' => 'required|numeric|in:0,1',
	            'homepage' => 'required|numeric|in:0,1',
	            'thumbnailImg' => 'required|numeric',
	            'bannerImage' => 'sometimes|nullable|numeric',
	            'pinImage' => 'sometimes|nullable|numeric',
	            'link' => 'sometimes|nullable|url:http,https',
	            'date' => 'required',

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

	        	$newsroom = NewsroomModel::where(['id' => $id])->first();
	        	
	        	if (empty($newsroom)) {
	        		
	        		$this->status = array(
						'error' => true,
						'eType' => 'final',
						'msg' => 'Something went wrong'
					);				

					return json_encode($this->status);
	        	}

	        	$newsroom->title = $request->post('title');
	        	$newsroom->slug = Str::slug($request->post('slug'));
	        	$newsroom->shortDescription = $request->post('shortDescription');
	        	$newsroom->description = $request->post('description');
	        	$newsroom->isActive = $request->post('status');
	        	$newsroom->homepage = $request->post('homepage');
	        	$newsroom->thumbnail = $request->post('thumbnailImg');
	        	$newsroom->bannerImage = $request->post('bannerImage');
	        	$newsroom->pinImage = $request->post('pinImage');
	        	$newsroom->link = $request->post('link');
	        	$newsroom->date = $request->post('date');
	        	$isUpdated = $newsroom->save();

	        	if ($isUpdated) {

	        		$data = [
				    	'admin_id' => adminId(),
					    'module' => $request->post('module'),
					    'contentId' => $newsroom->id,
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
						'msg' => 'News has been updated successfully.'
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

			if (!can('delete', 'newsroom')){
				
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
	        	$getData = NewsroomModel::where('id', '=', $id)->first();	        	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('newsroom', $id);

	        		//Delete Product
	        		$isDeleted = NewsroomModel::where('id', $id)->delete();

        			if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'News has been deleted successfully.'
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
			if (!can('delete', 'newsroom')){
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
	        	$getData = NewsroomModel::whereIn('id', $ids)->get();	             	
	        	
	        	if (!empty($getData)) {

	        		deleteMetaData('newsroom', $ids);

	        		$isDeleted = NewsroomModel::whereIn('id', $ids)->delete();
	        		
	        		if ($isDeleted) {
        				$this->status = array(
							'error' => false,								
							'msg' => 'News has been deleted successfully.'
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