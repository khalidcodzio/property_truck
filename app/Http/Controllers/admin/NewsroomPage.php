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

class NewsroomPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'newsroomPage')){
			return redirect(route('adminDashboard'));
		}

		$cms = new CmsModel();
		$banner = $cms->getCms('newsroom', 'banner');

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Newsroom Page',
			'pageTitle' => 'Newsroom Page',
			'menu' => 'newsroom-page',
			'allowMedia' => true,
			'banner' => json_decode($banner),
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('newsroomPage'),
		);
		
		return view('admin/cms/newsroomPage', $data);

	}

	public function doUpdateNewsroomBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'newsroomPage')){
				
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
			    'heading' => 'required',
			    'email' => 'required|email',
			    'phoneNumber' => 'required',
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

	        		'heading' => $request->post('heading'),
	        		'email' => $request->post('email'),
	        		'phoneNumber' => $request->post('phoneNumber'),

	        		'desktopBannerImage' => $request->post('desktopBannerImage'),
	        		'mobileBannerImage' => $request->post('mobileBannerImage'),	        		
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'newsroom',
	        		'section' => 'banner',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Newsroom page banner information has been successfully updated.'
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
	

}