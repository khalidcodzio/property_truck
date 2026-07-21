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

class BlogPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'blogPage')){
			return redirect(route('adminDashboard'));
		}

		$adminId = adminId();
		$cms = new CmsModel();
		$banner = $cms->getCms('blog', 'banner');
		$whoWeAre = $cms->getCms('blog', 'whoWeAre');
		$value = $cms->getCms('blog', 'value');
		$companyProfile = $cms->getCms('blog', 'companyProfile');

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Blog Page',
			'pageTitle' => 'Blog Page',
			'menu' => 'blog-page',
			'allowMedia' => true,
			'cms' => json_decode($banner),
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('blogPage'),
		);
		
		return view('admin/cms/blogPage', $data);

	}

	public function doUpdateBlogCms(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'blogPage')){
				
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

			    'commitmentStatus' => 'required|numeric|in:0,1',
			    'commitmentHeading' => 'required',
			    'commitmentTitle' => 'required',
			    'commitmentButton' => 'required',
			    'commitmentButtonLink' => 'required',
			    'commitmentDescription' => 'sometimes|nullable',
			    'commitmentImage' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'title' => 'title',
			    'description' => 'description',
			    'desktopBannerImage' => 'desktop banner image',
			    'mobileBannerImage' => 'mobile banner image',

			    'commitmentStatus' => 'status',
			    'commitmentHeading' => 'heading',
			    'commitmentTitle' => 'title',
			    'commitmentButton' => 'button',
			    'commitmentButtonLink' => 'button link',
			    'commitmentDescription' => 'description',
			    'commitmentImage' => 'background image',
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
	        		'commitment' => [
	        			'status' => $request->post('commitmentStatus'),
	        			'heading' => $request->post('commitmentHeading'),
	        			'title' => $request->post('commitmentTitle'),
	        			'button' => $request->post('commitmentButton'),
	        			'buttonLink' => $request->post('commitmentButtonLink'),
	        			'description' => $request->post('commitmentDescription'),
	        			'image' => $request->post('commitmentImage'),
	        		]  		
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'blog',
	        		'section' => 'banner',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'The section has been successfully updated.'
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

	    // // Initialize the data structure
	    $data = [
	        'banner' => $this->getBanner($cms),
	        'whoWeAre' => $this->getWhoWeAre($cms),
	        'companyProfile' => $this->getCompanyProfile($cms),
	        'value' => $this->getValue($cms),
	    ];

	    return response()->json($data);
	}

	private function getBanner($cms) {
	    $data = json_decode($cms->getCms('about', 'banner'), true) ?? [];
	    $data['status'] = (int) $data['status'];
	    $data['desktopBannerImage'] = getImg($data['desktopBannerImage']);
	    $data['mobileBannerImage'] = getImg($data['mobileBannerImage']);
	    return $data;
	}

	private function getWhoWeAre($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('about', 'whoWeAre', true)) ?? (object) [];

	    $data->status = (int) $data->status;

	    // Transform the images array using Laravel Collections
	    $data->images = collect($data->images ?? [])
	        ->map(function ($image) {
	            return getImg($image->image); // Transform each image URL
	        })
	        ->toArray(); // Convert the collection back to an array

	    return $data; // Return the modified data
	}

	private function getCompanyProfile($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('about', 'companyProfile', true)) ?? (object) [];

	    if (!empty($data)) {
	    	$data->status = (int) $data->status;
	    }

	    // Update leadership images
	    if (isset($data->leadership)) {

	    	$data->leadership->status = (int) $data->leadership->status;

	    	// Initialize the leaders array
    		$leaders = [];

    		$leader1 = [
	            'name' => $data->leadership->name1 ?? null,
	            'designation' => $data->leadership->designation1 ?? null,
	            'description' => $data->leadership->description1 ?? null,
	            'image' => getImg($data->leadership->image1),
	        ];
	        $leaders[] = $leader1;

	        $leader2 = [
	            'name' => $data->leadership->name2 ?? null,
	            'designation' => $data->leadership->designation2 ?? null,
	            'description' => $data->leadership->description2 ?? null,
	            'image' => getImg($data->leadership->image2),
	        ];
	        $leaders[] = $leader2;

	        // if (isset($data->leadership->image1)) {
	        //     $data->leadership->image1 = getImg($data->leadership->image1);
	        // }
	        // if (isset($data->leadership->image2)) {
	        //     $data->leadership->image2 = getImg($data->leadership->image2);
	        // }

	        // Replace the old structure with the new one
		    $data->leadership = [
		        'status' => $data->leadership->status,
		        'heading' => $data->leadership->heading ?? null,
		        'leaders' => $leaders,
		    ];
	    }

	    // Update journey images using foreach
	    if (isset($data->journey) && is_array($data->journey->list)) {

	    	$data->journey->status = (int) $data->journey->status;

	        foreach ($data->journey->list as &$item) {
	            if (isset($item->image)) {
	                $item->image = getImg($item->image);
	            }
	        }
	    }

	    // Update team images using foreach
	    if (isset($data->team) && is_array($data->team->list)) {

	    	$data->team->status = (int) $data->team->status;

	        foreach ($data->team->list as &$item) {
	            if (isset($item->image)) {
	                $item->image = getImg($item->image);
	            }
	        }
	    }

	    // Update brand story image
	    if (isset($data->brandStory)) {

	    	$data->brandStory->status = (int) $data->brandStory->status;

	        if (isset($data->brandStory->image)) {
	            $data->brandStory->image = getImg($data->brandStory->image);
	        }
	    }

	    return $data; // Return the modified data
	}

	private function getValue($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('about', 'value', true)) ?? (object) [];
	    $data->status = (int) $data->status;

	    $this->transformImages($data);

	    return $data; // Return the modified data
	}

	private function transformImages(&$data) {
	    if (is_object($data) || is_array($data)) {
	        foreach ($data as $key => &$value) {
	            if ($key === 'image' && is_numeric($value)) {
	                // Replace the image ID with its URL
	                $value = getImg($value);
	            } elseif (is_object($value) || is_array($value)) {
	                // Recursively process nested objects or arrays
	                $this->transformImages($value);
	            }
	        }
	    }
	}

}