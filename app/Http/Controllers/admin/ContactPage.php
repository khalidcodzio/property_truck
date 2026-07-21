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
use App\Models\ContactModel;
use App\Models\NewsletterModel;

class ContactPage extends Controller {

	private $status = array();

	public function contact(Request $request) {

		if (!can('read', 'contactPage')){
			return redirect(route('adminDashboard'));
		}

		$cms = new CmsModel();
		$banner = $cms->getCms('contact', 'banner');
		$contactInfo = $cms->getCms('contact', 'contactInformation');
		$officeInfo = $cms->getCms('contact', 'officeInformation');
		$contactFormInfo = $cms->getCms('contact', 'contactFormInformation');

		$adminId = adminId();
		$adminData = AdminModel::where('id', $adminId)->first();

		$aboutPageData = AboutPageModel::latest('id')->first();

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Contact Page',
			'pageTitle' => 'Contact Page',
			'menu' => 'contact-page',
			'allowMedia' => true,
			'banner' => json_decode($banner),
			'contactInfo' => json_decode($contactInfo),
			'officeInfo' => json_decode($officeInfo),
			'contactFormInfo' => json_decode($contactFormInfo),
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('contactPage'),
		);
		
		return view('admin/cms/contactPage', $data);

	}

	public function doUpdateContactBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'contactPage')){
				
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
	        		'page' => 'contact',
	        		'section' => 'banner',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Contact page banner information has been successfully updated.'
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

	public function doUpdateContactInformation(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'contactPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'phone' => 'sometimes|nullable',
			    'tollFreeNo' => 'sometimes|nullable',
			    'email' => 'sometimes|nullable|email',
			    'cinNo' => 'sometimes|nullable',
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'phone' => 'phone',
			    'tollFreeNo' => 'toll free no',
			    'email' => 'email',
			    'cinNo' => 'CIN No',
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
	        		'phone' => $request->post('phone'),
	        		'tollFreeNo' => $request->post('tollFreeNo'),
	        		'email' => $request->post('email'),
	        		'cinNo' => $request->post('cinNo'),	        		
	        	];

	        	$cms = new CmsModel();
	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'contact',
	        		'section' => 'contactInformation',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Contact page contact information has been successfully updated.'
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

	public function doUpdateOfficeInformation(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'contactPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'corporateOfficeStatus' => 'required|numeric|in:0,1',
				'corporateOfficeHeading' => 'required',
				'corporateOfficeAddress' => 'required',
				'corporateOfficeMapLink' => 'required',
				'corporateOfficeImage' => 'required|numeric',
				'registeredOfficeStatus' => 'required|numeric|in:0,1',
				'registeredOfficeHeading' => 'required',
				'registeredOfficeAddress' => 'required',
				'registeredOfficeMapLink' => 'required',
				'registeredOfficeImage' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'corporateOfficeStatus' => 'status',
			    'corporateOfficeHeading' => 'heading',
			    'corporateOfficeAddress' => 'address',
			    'corporateOfficeMapLink' => 'map link',
			    'corporateOfficeImage' => 'image',
			    'registeredOfficeStatus' => 'status',
			    'registeredOfficeHeading' => 'heading',
			    'registeredOfficeAddress' => 'address',
			    'registeredOfficeMapLink' => 'map link',
			    'registeredOfficeImage' => 'image',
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

	        	$data = [
	        		'corporateOfficeStatus' => $request->post('corporateOfficeStatus'),
	        		'corporateOfficeHeading' => $request->post('corporateOfficeHeading'),
	        		'corporateOfficeAddress' => $request->post('corporateOfficeAddress'),
	        		'corporateOfficeMapLink' => $request->post('corporateOfficeMapLink'),
	        		'corporateOfficeImage' => $request->post('corporateOfficeImage'),
	        		'registeredOfficeStatus' => $request->post('registeredOfficeStatus'),
	        		'registeredOfficeHeading' => $request->post('registeredOfficeHeading'),
	        		'registeredOfficeAddress' => $request->post('registeredOfficeAddress'),
	        		'registeredOfficeMapLink' => $request->post('registeredOfficeMapLink'),
	        		'registeredOfficeImage' => $request->post('registeredOfficeImage'),
	        	];

	        	$cms = new CmsModel();
	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'contact',
	        		'section' => 'officeInformation',
				    'content' => json_encode($data),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Contact page office information has been successfully updated.'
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

	public function doUpdateContactForm(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'contactPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'corporateOfficeHeading' => 'required',
			    'description' => 'required',
			    'contactFormImage' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'corporateOfficeHeading' => 'heading',
			    'description' => 'description',
			    'contactFormImage' => 'image',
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

	        	$data = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('corporateOfficeHeading'),
	        		'description' => $request->post('description'),
	        		'contactFormImage' => $request->post('contactFormImage'),
	        	];

	        	$cms = new CmsModel();
	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'contact',
	        		'section' => 'contactFormInformation',
				    'content' => json_encode($data),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Contact page contact form information has been successfully updated.'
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
	    $banner = json_decode($cms->getCms('contact', 'banner')) ?? (object) [];
	    $contactInfo = json_decode($cms->getCms('contact', 'contactInformation')) ?? (object) [];
	    $officeInfo = json_decode($cms->getCms('contact', 'officeInformation')) ?? (object) [];
	    $contactFormInfo = json_decode($cms->getCms('contact', 'contactFormInformation')) ?? (object) [];

	    if (!empty($banner)) {
	    	$banner->status = (int) $banner->status;
	    	$banner->desktopBannerImage = getImg($banner->desktopBannerImage);
	    	$banner->mobileBannerImage = getImg($banner->mobileBannerImage);
	    }

	    if (!empty($contactInfo)) {
	    	$contactInfo->status = (int) $contactInfo->status;
	    }

	    if (!empty($officeInfo)) {
	    	$officeInfo = [
	    		[
	    			'status' => (int) $officeInfo->corporateOfficeStatus,
	    			'heading' => $officeInfo->corporateOfficeHeading,
	    			'address' => $officeInfo->corporateOfficeAddress,
	    			'map' => $officeInfo->corporateOfficeMapLink,
	    			'image' => getImg($officeInfo->corporateOfficeImage),
	    		],
	    		[
	    			'status' => (int) $officeInfo->registeredOfficeStatus,
	    			'heading' => $officeInfo->registeredOfficeHeading,
	    			'address' => $officeInfo->registeredOfficeAddress,
	    			'map' => $officeInfo->registeredOfficeMapLink,
	    			'image' => getImg($officeInfo->registeredOfficeImage),
	    		],
	    	];

	    }

	    if (!empty($contactFormInfo)) {
	    	$contactFormInfo->status = (int) $contactFormInfo->status;
	    	$contactFormInfo->contactFormImage = getImg($contactFormInfo->contactFormImage);
	    }

	    // // Initialize the data structure
	    $data = [
	        'banner' => $banner,
	        'contactInfo' => $contactInfo,
	        'officeInfo' => $officeInfo,
	        'contactFormInfo' => $contactFormInfo,
	        'meta' => getApiMetaData('contactPage'),
	    ];

	    return response()->json($data);
	}

	public function enquiry(Request $request) {
		$validator = Validator::make($request->post(), [
			'name' => 'required',
			'phone' => 'required|numeric',
		    'enquiryType' => 'required',
		    'enquiry' => 'required',
		    'email' => 'sometimes|nullable|email',
		    'message' => 'sometimes|nullable',
		], [
		])->setAttributeNames([
		    'enquiryType' => 'enquiry type',
		]);

        if ($validator->fails()) {
            
            $errors = $validator->errors()->getMessages();

			return response()->json([
				'error' => true,
				'eType' => 'field',
				'status' => 400,
				'errors' => $errors,
				'msg' => 'Validation failed'
			]);

        } else {

        	$obj = [
        		'name' => $request->post('name'),
        		'phone' => $request->post('phone'),
        		'email' => $request->post('email') ?? null,
        		'enquiryType' => $request->post('enquiryType'),
        		'enquiry' => $request->post('enquiry'),
        		'message' => $request->post('message') ?? null,
        	];

        	$isAdded = ContactModel::create($obj);

        	if ($isAdded) {
				$result =  array(
					'error' => false,
					'status' => 200,					
					'msg' => 'Thank you for contacting us.'
				);
			} else {
				$result = array(
					'error' => true,
					'eType' => 'final',
					'status' => 400,
					'msg' => 'Something went wrong.'
				);
			}

			return response()->json($result);
        	
        }
	}

	public function newsletter(Request $request) {
		$validator = Validator::make($request->post(), [
		    'email' => 'required|email',
		]);

        if ($validator->fails()) {
            
            $errors = $validator->errors()->getMessages();

			return response()->json([
				'error' => true,
				'eType' => 'field',
				'status' => 400,
				'errors' => $errors,
				'msg' => 'Validation failed'
			]);

        } else {

        	$email = $request->post('email');

        	$exist = NewsletterModel::where('email', $email)->get()->count();

        	if ($exist) {
        		$result = array(
					'error' => true,
					'eType' => 'final',
					'status' => 400,
					'msg' => 'The email is already subscribed.'
				);

				return response()->json($result);
        	}

        	$obj = [
        		'email' => $email,
        	];

        	$isAdded = NewsletterModel::create($obj);

        	if ($isAdded) {
				$result =  array(
					'error' => false,
					'status' => 200,					
					'msg' => 'Thank you for subscribing the newsletter.'
				);
			} else {
				$result = array(
					'error' => true,
					'eType' => 'final',
					'status' => 400,
					'msg' => 'Something went wrong.'
				);
			}

			return response()->json($result);
        	
        }
	}
	

}