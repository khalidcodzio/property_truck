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
use App\Models\BannerModel;
use App\Models\AboutPageModel;
use App\Models\CmsModel;

class AboutPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'aboutPage')){
			return redirect(route('adminDashboard'));
		}

		$adminId = adminId();
		$cms = new CmsModel();
		$banner = $cms->getCms('about', 'banner');
		$whoWeAre = $cms->getCms('about', 'whoWeAre');
		$value = $cms->getCms('about', 'value');
		$companyProfile = $cms->getCms('about', 'companyProfile');

		// echo "<pre>";
		// print_r(json_decode($companyProfile));
		// die();

		$adminData = AdminModel::where('id', $adminId)->first();

		$aboutPageData = AboutPageModel::latest('id')->first();

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'About Page',
			'pageTitle' => 'About Page',
			'menu' => 'about-page',
			'allowMedia' => true,
			'editor' => true,
			'banner' => json_decode($banner),
			'whoWeAre' => json_decode($whoWeAre),
			'value' => json_decode($value),
			'companyProfile' => json_decode($companyProfile),
			'customerStories' => null,
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('aboutPage'),
		);
		
		return view('admin/cms/aboutPage', $data);

	}

	public function doUpdateAboutBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'aboutPage')){
				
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
	        		'page' => 'about',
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

	public function doUpdateAboutWhoWeAre(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'aboutPage')){
				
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
			    'description' => 'required',
			    'whoWeAreImage.*' => 'required|numeric'
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'title' => 'title',
			    'description' => 'description',
			    'whoWeAreImage.*' => 'image',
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

	        	$imagesData = [];
	        	$images = $request->post('whoWeAreImage');

	        	for ($i=0; $i < count($images); $i++) { 
	        		$imagesData[$i] = ['image' => $images[$i],];
	        	}


	        	$whoWeAre = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'description' => $request->post('description'),
	        		'images' => $imagesData	        		
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'about',
	        		'section' => 'whoWeAre',
				    'content' => json_encode($whoWeAre),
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

	public function doUpdateAboutPurpose(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'aboutPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'required|string',

			    'visionHeading' => 'required|string',
			    'visionImage' => 'required|numeric',
			    'visionDescription' => 'required',

			    'missionHeading' => 'required|string',
			    'missionImage' => 'required|numeric',
			    'missionDescription' => 'required',

			    'valueHeading' => 'required|string',
			    'valueImage' => 'required|numeric',
			    'valueDescription' => 'required',
			], [
			    // Custom error messages (optional)
			])->setAttributeNames([
				'status' => 'status',
			    'heading' => 'heading',
			    'visionHeading' => 'heading',
			    'visionImage' => 'image',
			    'visionDescription' => 'description',
			    'missionHeading' => 'heading',
			    'missionImage' => 'image',
			    'missionDescription' => 'description',
			    'valueHeading' => 'heading',
			    'valueImage' => 'image',
			    'valueDescription' => 'description',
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

	        	$valueSection = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'vision' => [
	        			'heading' => $request->post('visionHeading'),
	        			'image' => $request->post('visionImage'),
	        			'description' => $request->post('visionDescription'),
	        		],
	        		'mission' => [
	        			'heading' => $request->post('missionHeading'),
	        			'image' => $request->post('missionImage'),
	        			'description' => $request->post('missionDescription'),
	        		],
	        		'value' => [
	        			'heading' => $request->post('valueHeading'),
	        			'image' => $request->post('valueImage'),
	        			'description' => $request->post('valueDescription'),
	        		],
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'about',
	        		'section' => 'value',
				    'content' => json_encode($valueSection),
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

	public function doUpdateCompanyProfile(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'aboutPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			// echo "<pre>";
			// print_r($_POST);
			// die();

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'required',

			    'leadershipStatus' => 'required|numeric|in:0,1',
			    'leadershipHeading' => 'required',
			    'leaderName1' => 'required',
			    'leaderDesignation1' => 'required',
			    'leaderDescription1' => 'required',
			    'leaderImage1' => 'required|numeric',
			    'leaderName2' => 'required',
			    'leaderDesignation2' => 'required',
			    'leaderDescription2' => 'required',
			    'leaderImage2' => 'required|numeric',

			    'journeyStatus' => 'required|numeric|in:0,1',
			    'journeyHeading' => 'required',
			    'journeyName.*' => 'required',
			    'journeyImage.*' => 'required|numeric',
			    'journeyDescription.*' => 'required',

			    'teamStatus' => 'required|numeric|in:0,1',
			    'teamHeading' => 'required',
			    'name.*' => 'required',
			    'externalLink.*' => 'sometimes|nullable',
			    'teamImage.*' => 'required|numeric',
			    'designation.*' => 'required',

			    'brandStoryStatus' => 'required|numeric|in:0,1',
			    'brandStoryHeading' => 'required',
			    'brandStoryDescription' => 'required',
			    'brandStoryImage' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'status' => 'status',
			    'leadershipStatus' => 'status',
			    
			    'leadershipHeading' => 'heading',
			    'leaderName1' => 'name',
			    'leaderDesignation1' => 'designation',
			    'leaderDescription1' => 'description',
			    'leaderImage1' => 'image',
			    'leaderName2' => 'name',
			    'leaderDesignation2' => 'designation',
			    'leaderDescription2' => 'description',
			    'leaderImage2' => 'image',

			    'journeyStatus' => 'status',
			    'journeyHeading' => 'heading',
			    'journeyName.*' => 'name',
			    'journeyImage.*' => 'image',
			    'journeyDescription.*' => 'description',

			    'teamStatus' => 'status',
			    'teamHeading' => 'heading',
			    'name.*' => 'title',
			    'teamImage.*' => 'image',
			    'externalLink' => 'external link',
			    'designation.*' => 'designation',

			    'brandStoryStatus' => 'status',
			    'brandStoryHeading' => 'heading',
			    'brandStoryDescription' => 'description',
			    'brandStoryImage' => 'image',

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

	        	$journeyList = [];
	        	$journeyName = $request->post('journeyName');
	        	$journeyImage = $request->post('journeyImage');
	        	$journeyDescription = $request->post('journeyDescription');

	        	for ($i=0; $i < count($journeyName); $i++) { 
	        		$journeyList[$i] = [
	        			'name' => $journeyName[$i],
	        			'image' => $journeyImage[$i],
	        			'description' => $journeyDescription[$i],
	        		];
	        	}

	        	$teamList = [];
	        	$teamName = $request->post('name');
	        	$teamDesignation = $request->post('designation');
	        	$teamImage = $request->post('teamImage');
	        	$externalLink = $request->post('externalLink');

	        	for ($i=0; $i < count($teamName); $i++) { 
	        		$teamList[$i] = [
	        			'name' => $teamName[$i],
	        			'designation' => $teamDesignation[$i],
	        			'image' => $teamImage[$i],
	        			'externalLink' => $externalLink[$i],
	        		];
	        	}


	        	$companyProfile = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),

	        		'leadership' => [
	        			'status' => $request->post('leadershipStatus'),
	        			'heading' => $request->post('leadershipHeading'),
	        			
	        			'name1' => $request->post('leaderName1'),
	        			'designation1' => $request->post('leaderDesignation1'),
	        			'description1' => $request->post('leaderDescription1'),
	        			'image1' => $request->post('leaderImage1'),

	        			'name2' => $request->post('leaderName2'),
	        			'designation2' => $request->post('leaderDesignation2'),
	        			'description2' => $request->post('leaderDescription2'),
	        			'image2' => $request->post('leaderImage2'),
	        		],

	        		'journey' => [
	        			'status' => $request->post('journeyStatus'),
	        			'heading' => $request->post('journeyHeading'),
	        			'list' => $journeyList
	        		],

	        		'team' => [
	        			'status' => $request->post('teamStatus'),
	        			'heading' => $request->post('teamHeading'),
	        			'list' => $teamList
	        		],

	        		'brandStory' => [
	        			'status' => $request->post('brandStoryStatus'),
	        			'heading' => $request->post('brandStoryHeading'),
	        			'description' => $request->post('brandStoryDescription'),
	        			'image' => $request->post('brandStoryImage')
	        		],
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'about',
	        		'section' => 'companyProfile',
				    'content' => json_encode($companyProfile),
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

	public function doUpdateHomeMission(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'homepage')){
				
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
			    'title' => 'required',
			    'description' => 'required',
			    'buttonName' => 'required',
			    'buttonUrl' => 'required',
			    'backgroundImage' => 'required|numeric',
			], [
			    // Custom error messages (optional)
			])->setAttributeNames([
			    'heading' => 'Heading',
			    'backgroundImage' => 'Background Image',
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


	        	$mission = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'title' => $request->post('title'),
	        		'description' => $request->post('description'),
	        		'buttonName' => $request->post('buttonName'),
	        		'buttonUrl' => $request->post('buttonUrl'),
	        		'backgroundImage' => $request->post('backgroundImage'),
	        	];

	        	$obj = [
	        		'admin_id' => adminId(),
	        		'mission' => json_encode($mission)
	        	];

	        	$id = HomepageModel::latest('id')->value('id');

	        	HomepageModel::updateOrCreate(
				    ['id' => $id ?? 1],
				    $obj
				);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Homepage mission has been successfully updated.'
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
	        'banners' => $this->getBanners($cms),
	        'whoWeAre' => $this->getWhoWeAre($cms),
	        'companyProfile' => $this->getCompanyProfile($cms),
	        'value' => $this->getValue($cms),
	        'meta' => getApiMetaData('aboutPage'),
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

	private function getBanners() {
	    return BannerModel::where(['isActive' => 1, 'page' => 'about'])
	        ->latest()
	        ->get()
	        ->map(function ($banner) {
	            return [
	                'page' => $banner->page,
	                'title' => $banner->title,
	                'description' => $banner->description,
	                'buttonName' => $banner->buttonName,
	                'buttonUrl' => $banner->buttonUrl,
	                'bannerImage' => getImg($banner->bannerImage),
	                'mobileBannerImage' => getImg($banner->mobileBannerImage),
	            ];
	        });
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