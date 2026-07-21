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

use App\Models\MediaModel;
use App\Models\AdminModel;
use App\Models\SettingModel;
use App\Models\HomepageModel;
use App\Models\AboutPageModel;
use App\Models\CmsModel;

class CsrPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'csrPage')){
			return redirect(route('adminDashboard'));
		}

		$adminId = adminId();
		$cms = new CmsModel();
		$banner = $cms->getCms('csr', 'banner');
		$about = $cms->getCms('csr', 'about');
		$health = $cms->getCms('csr', 'health');
		$community = $cms->getCms('csr', 'community');

		// echo "<pre>";
		// print_r(json_decode($health));
		// die();

		$adminData = AdminModel::where('id', $adminId)->first();

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Csr Page',
			'pageTitle' => 'Csr Page',
			'menu' => 'csr-page',
			'allowMedia' => true,
			'editor' => true,
			'banner' => json_decode($banner),
			'about' => json_decode($about),
			'health' => json_decode($health),
			'community' => json_decode($community),
			'companyProfile' => null,
			'value' => null,
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('csrPage'),
		);
		
		return view('admin/cms/csrPage', $data);

	}

	public function doUpdateBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'csrPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'title' => 'required',
			    'description' => 'sometimes|nullable',
			    'desktopBannerImage' => 'required|numeric',
			    'mobileBannerImage' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'title' => 'title',
			    'description' => 'description',
			    'desktopBannerImage' => 'desktop banner image',
			    'mobileBannerImage' => 'mobile banner image',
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


	        	$banner = [
	        		'status' => $request->post('status'),
	        		'title' => $request->post('title'),
	        		'description' => $request->post('description'),
	        		'desktopBannerImage' => $request->post('desktopBannerImage'),
	        		'mobileBannerImage' => $request->post('mobileBannerImage'),	        		
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'csr',
	        		'section' => 'banner',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Banner section has been successfully updated.'
				);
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

	public function doUpdateAbout(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'csrPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}			

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'title' => 'required',
			    'description' => 'required',
			    'aboutImage' => 'required|numeric',

			    'leftSectionTitle' => 'required',
			    'leftSectionDescription' => 'required',
			    'leftSectionImage' => 'required|numeric',
			    'leftSectionStatus' => 'required|numeric|in:0,1',

			    'rightSectionTitle' => 'required',
			    'rightSectionDescription' => 'required',
			    'rightSectionImage' => 'required|numeric',
			    'rightSectionStatus' => 'required|numeric|in:0,1',
			    'lastDescription' => 'required',
			], [
			])->setAttributeNames([
			    'aboutImage' => 'image',
			    'leftSectionTitle' => 'title',
			    'leftSectionDescription' => 'description',
			    'leftSectionImage' => 'image',
			    'leftSectionStatus' => 'status',

			    'rightSectionTitle' => 'title',
			    'rightSectionDescription' => 'description',
			    'rightSectionImage' => 'image',
			    'rightSectionStatus' => 'status',
			    'lastDescription' => 'description',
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


	        	$banner = [
	        		'status' => $request->post('status'),
	        		'title' => $request->post('title'),
	        		'description' => $request->post('description'),
	        		'aboutImage' => $request->post('aboutImage'),
	        		'section' => [
	        			'left' => [
							'title' => $request->post('leftSectionTitle'),
							'description' => $request->post('leftSectionDescription'),
							'image' => $request->post('leftSectionImage'),
							'status' => $request->post('leftSectionStatus'),
        				],
        				'right' => [
							'title' => $request->post('rightSectionTitle'),
							'description' => $request->post('rightSectionDescription'),
							'image' => $request->post('rightSectionImage'),
							'status' => $request->post('rightSectionStatus'),
        				],
	        		],
	        		'lastDescription' => $request->post('lastDescription'),
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'csr',
	        		'section' => 'about',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'About section has been successfully updated.'
				);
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

	public function doUpdateHealth(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'csrPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'required',

			    'section1Heading' => 'required',
			    'section1Status' => 'required|numeric|in:0,1',
			    'healthSection1Image' => 'required|numeric',
			    'section1Description' => 'required',
			    'section1Number1' => 'sometimes|nullable',
			    'section1Subtitle1' => 'sometimes|nullable',
			    'section1Number2' => 'sometimes|nullable',
			    'section1Subtitle2' => 'sometimes|nullable',

			    'section2Heading' => 'required',
			    'section2Status' => 'required|numeric|in:0,1',
			    'healthSection2Image' => 'required|numeric',
			    'section2Description' => 'required',
			    'section2Number1' => 'sometimes|nullable',
			    'section2Subtitle1' => 'sometimes|nullable',
			    'section2Number2' => 'sometimes|nullable',
			    'section2Subtitle2' => 'sometimes|nullable',

			    'section3Heading' => 'required',
			    'section3Status' => 'required|numeric|in:0,1',
			    'healthSection3Image' => 'required|numeric',
			    'section3Description' => 'required',
			    'section3Number1' => 'sometimes|nullable',
			    'section3Subtitle1' => 'sometimes|nullable',
			    'section3Number2' => 'sometimes|nullable',
			    'section3Subtitle2' => 'sometimes|nullable',			    
			], [
			])->setAttributeNames([
			    'section1Heading' => 'heading',
			    'section1Status' => 'status',
			    'healthSection1Image' => 'image',
			    'section1Description' => 'description',
			    'section1Number1' => 'number',
			    'section1Subtitle1' => 'subtitle',
			    'section1Number2' => 'number',
			    'section1Subtitle2' => 'subtitle',

			    'section2Heading' => 'heading',
			    'section2Status' => 'status',
			    'healthSection2Image' => 'image',
			    'section2Description' => 'description',
			    'section2Number1' => 'number',
			    'section2Subtitle1' => 'subtitle',
			    'section2Number2' => 'number',
			    'section2Subtitle2' => 'subtitle',

			    'section3Heading' => 'heading',
			    'section3Status' => 'status',
			    'healthSection3Image' => 'image',
			    'section3Description' => 'description',
			    'section3Number1' => 'number',
			    'section3Subtitle1' => 'subtitle',
			    'section3Number2' => 'number',
			    'section3Subtitle2' => 'subtitle',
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

	        	$health = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'sections' => [
	        			'one' => [
	        				'status' => $request->post('section1Status'),
	        				'heading' => $request->post('section1Heading'),
	        				'image' => $request->post('healthSection1Image'),
	        				'description' => $request->post('section1Description'),
	        				'number1' => $request->post('section1Number1'),
	        				'subtitle1' => $request->post('section1Subtitle1'),
	        				'number2' => $request->post('section1Number2'),
	        				'subtitle2' => $request->post('section1Subtitle2'),
	        			],
	        			'two' => [
	        				'status' => $request->post('section2Status'),
	        				'heading' => $request->post('section2Heading'),
	        				'image' => $request->post('healthSection2Image'),
	        				'description' => $request->post('section2Description'),
	        				'number1' => $request->post('section2Number1'),
	        				'subtitle1' => $request->post('section2Subtitle1'),
	        				'number2' => $request->post('section2Number2'),
	        				'subtitle2' => $request->post('section2Subtitle2'),
	        			],
	        			'three' => [
	        				'status' => $request->post('section3Status'),
	        				'heading' => $request->post('section3Heading'),
	        				'image' => $request->post('healthSection3Image'),
	        				'description' => $request->post('section3Description'),
	        				'number1' => $request->post('section3Number1'),
	        				'subtitle1' => $request->post('section3Subtitle1'),
	        				'number2' => $request->post('section3Number2'),
	        				'subtitle2' => $request->post('section3Subtitle2'),
	        			],
	        		]
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'csr',
	        		'section' => 'health',
				    'content' => json_encode($health),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'The section content has been successfully updated.'
				);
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

	public function doUpdateCommunitiy(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'csrPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'required',

			    'section1Heading' => 'required',
			    'section1Status' => 'required|numeric|in:0,1',
			    'section1Image' => 'required|numeric',
			    'section1Description' => 'required',
			    'section1Number' => 'sometimes|nullable',
			    'section1Subtitle' => 'sometimes|nullable',

			    'section2Heading' => 'required',
			    'section2Status' => 'required|numeric|in:0,1',
			    'section2Image' => 'required|numeric',
			    'section2Description' => 'required',
			    'section2Number' => 'sometimes|nullable',
			    'section2Subtitle' => 'sometimes|nullable',
			], [
			])->setAttributeNames([
			    'section1Heading' => 'heading',
			    'section1Status' => 'status',
			    'section1Image' => 'image',
			    'section1Description' => 'description',
			    'section1Number' => 'number',
			    'section1Subtitle' => 'subtitle',

			    'section2Heading' => 'heading',
			    'section2Status' => 'status',
			    'section2Image' => 'image',
			    'section2Description' => 'description',
			    'section2Number' => 'number',
			    'section2Subtitle' => 'subtitle',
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

	        	$health = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'sections' => [
	        			'one' => [
	        				'status' => $request->post('section1Status'),
	        				'heading' => $request->post('section1Heading'),
	        				'image' => $request->post('section1Image'),
	        				'description' => $request->post('section1Description'),
	        				'number' => $request->post('section1Number'),
	        				'subtitle' => $request->post('section1Subtitle'),
	        			],
	        			'two' => [
	        				'status' => $request->post('section2Status'),
	        				'heading' => $request->post('section2Heading'),
	        				'image' => $request->post('section2Image'),
	        				'description' => $request->post('section2Description'),
	        				'number' => $request->post('section2Number'),
	        				'subtitle' => $request->post('section2Subtitle'),
	        			],
	        		]
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'csr',
	        		'section' => 'community',
				    'content' => json_encode($health),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'The section content has been successfully updated.'
				);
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

	public function api(Request $request) {
	    $cms = new CmsModel();

	    $data = [
	        'banner' => $this->getBanner($cms),
	        'about' => $this->getAbout($cms),
	        'health' => $this->getHealthData($cms),
	        'community' => $this->getCommunityData($cms),
	        'meta' => getApiMetaData('csrPage'),
	    ];

	    return response()->json($data);
	}

	private function getBanner($cms) {
	    $data = json_decode($cms->getCms('csr', 'banner'), true) ?? [];
	    $data['status'] = (int) $data['status'];
	    $data['desktopBannerImage'] = getImg($data['desktopBannerImage']);
	    $data['mobileBannerImage'] = getImg($data['mobileBannerImage']);
	    return $data;
	}

	private function getAbout($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('csr', 'about', true)) ?? (object) [];

	    // Convert status to integer
	    $data->status = isset($data->status) ? (int) $data->status : 0;

	    // Process images safely
	    $data->aboutImage = isset($data->aboutImage) ? getImg($data->aboutImage) : null;

	    if (isset($data->section)) {

	    	$data->section->left->status = isset($data->section->left->status) ? (int) $data->section->left->status : 1;
	    	$data->section->right->status = isset($data->section->right->status) ? (int) $data->section->right->status : 1;

	        $data->section->left->image = isset($data->section->left->image) ? getImg($data->section->left->image) : null;
	        $data->section->right->image = isset($data->section->right->image) ? getImg($data->section->right->image) : null;
	    }

	    return $data; // Return the modified data
	}


	private function getHealthData($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('csr', 'health', true)) ?? (object) [];

	    if (!empty($data)) {
	        $data->status = (int) $data->status;

	        // Convert sections object to array and process each section
	        $sectionsArray = (array) $data->sections; // Convert sections object to associative array
	        $data->sections = array_values(array_map(function ($section) {
	            return [
	                'heading' => $section->heading ?? '',
	                'image' => getImg($section->image ?? ''),
	                'description' => $section->description ?? '',
	                'number1' => $section->number1 ?? '',
	                'subtitle1' => $section->subtitle1 ?? '',
	                'number2' => $section->number2 ?? '',
	                'subtitle2' => $section->subtitle2 ?? '',
	                'status' => (int) $section->status ?? 1,
	            ];
	        }, $sectionsArray)); // Use array_values to reset keys to 0, 1, 2, etc.
	    }

	    return $data;
	}

	private function getCommunityData($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('csr', 'community', true)) ?? (object) [];

	    if (!empty($data)) {
	        $data->status = (int) $data->status;

	        // Convert sections object to array and process each section
	        $sectionsArray = (array) $data->sections; // Convert sections object to associative array
	        $data->sections = array_values(array_map(function ($section) {
	            return [
	                'heading' => $section->heading ?? '',
	                'image' => getImg($section->image ?? ''),
	                'description' => $section->description ?? '',
	                'number' => $section->number ?? '',
	                'subtitle' => $section->subtitle ?? '',
	                'status' => (int) $section->status ?? 1,
	            ];
	        }, $sectionsArray)); // Use array_values to reset keys to 0, 1, 2, etc.
	    }

	    return $data;
	}

}