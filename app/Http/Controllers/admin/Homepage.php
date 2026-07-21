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
use App\Models\SolutionCategoryModel;
use App\Models\NewsroomModel;
use App\Models\ProjectModel;
use App\Models\BannerModel;
use App\Models\CmsModel;
use App\Models\MetaDataModel;

class Homepage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'homepage')){
			return redirect(route('adminDashboard'));
		}

		$adminId = adminId();
		$cms = new CmsModel();

		$features = $cms->getCms('home', 'features');
		$csr = $cms->getCms('home', 'csr');
		$about = $cms->getCms('home', 'about');
		$announcementBanner = $cms->getCms('home', 'announcementBanner');

		$adminData = AdminModel::where('id', $adminId)->first();

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Homepage',
			'pageTitle' => 'Homepage',
			'menu' => 'homepage',
			'allowMedia' => true,
			'editor' => true,
			'features' => json_decode($features),
			'csr' => json_decode($csr),
			'about' => json_decode($about),
			'announcementBanner' => json_decode($announcementBanner),
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('homepage'),
		);
		
		return view('admin/cms/homepage', $data);

	}

	public function doUpdateHomeFeatures(Request $request) {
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
			    'title1' => 'required',
			    'description1' => 'sometimes|nullable',
			    'featureImg1' => 'required|numeric',
			    'title2' => 'required',
			    'description2' => 'sometimes|nullable',
			    'featureImg2' => 'required|numeric',
			    'title3' => 'required',
			    'description3' => 'sometimes|nullable',
			    'featureImg3' => 'required|numeric',
			    'title4' => 'required',
			    'description4' => 'sometimes|nullable',
			    'featureImg4' => 'required|numeric',
			], [
			    // Custom error messages (optional)
			])->setAttributeNames([
			    'title1' => 'Title',
			    'description1' => 'Description',
			    'featureImg1' => 'Feature Image',
			    'title2' => 'Title',
			    'description2' => 'Description',
			    'featureImg2' => 'Feature Image',
			    'title3' => 'Title',
			    'description3' => 'Description',
			    'featureImg3' => 'Feature Image',
			    'title4' => 'Title',
			    'description4' => 'Description',
			    'featureImg4' => 'Feature Image',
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


	        	$features = [
	        		'status' => $request->post('status'),
	        		'title1' => $request->post('title1'),
	        		'description1' => $request->post('description1'),
	        		'featureImg1' => $request->post('featureImg1'),
	        		'title2' => $request->post('title2'),
	        		'description2' => $request->post('description2'),
	        		'featureImg2' => $request->post('featureImg2'),
	        		'title3' => $request->post('title3'),
	        		'description3' => $request->post('description3'),
	        		'featureImg3' => $request->post('featureImg3'),
	        		'title4' => $request->post('title4'),
	        		'description4' => $request->post('description4'),
	        		'featureImg4' => $request->post('featureImg4'),
	        	];

	        	// $obj = [
	        	// 	'admin_id' => adminId(),
	        	// 	'features' => json_encode($features)
	        	// ];

	        	//$id = $features = HomepageModel::latest('id')->value('id');

	        	// HomepageModel::updateOrCreate(
				//     ['id' => $id ?? 1],
				//     $obj
				// );

				$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'home',
	        		'section' => 'features',
				    'content' => json_encode($features),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Homepage features has been successfully updated.'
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

	public function doUpdateHomeCsr(Request $request) {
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
			    'description' => 'required',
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


	        	$csr = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'description' => $request->post('description'),
	        		'backgroundImage' => $request->post('backgroundImage'),
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'home',
	        		'section' => 'csr',
				    'content' => json_encode($csr),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Csr content has been successfully updated.'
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

	public function doUpdateHomeAbout(Request $request) {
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
			    'heading' => 'required|string',
			    'sectionDescription' => 'required',
			    'awardImage1' => 'required|numeric',
			    'awardImage2' => 'required|numeric',
			    'awardImage3' => 'required|numeric',
			    'awardImage4' => 'sometimes|nullable|numeric',
			    'awardImage5' => 'sometimes|nullable|numeric',

			    'name.*' => 'required|string',
			    'description.*' => 'required',
			    'sectionImage.*' => 'required|numeric'
			], [
			    // Custom error messages (optional)
			])->setAttributeNames([
			    'heading' => 'heading',
			    'status' => 'status',
			    'sectionDescription' => 'description',
			    'awardImage1' => 'award image',
			    'awardImage2' => 'award image',
			    'awardImage3' => 'award image',
			    'awardImage4' => 'award image',
			    'awardImage5' => 'award image',

			    'name.*' => 'name',
			    'description.*' => 'description',
			    'sectionImage.*' => 'section image',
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

	        	$sectionData = [];
	        	$names = $request->post('name');
	        	$descriptions = $request->post('description');
	        	$sectionImages = $request->post('sectionImage');	        

	        	for ($i=0; $i < count($names); $i++) { 
	        		$sectionData[$i] = [
	        			'name' => $names[$i],
	        			'description' => $descriptions[$i],
	        			'sectionImage' => $sectionImages[$i],
	        		];
	        	}

	        	$aboutSection = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'sectionDescription' => $request->post('sectionDescription'),
	        		'awardImage1' => $request->post('awardImage1'),
	        		'awardImage2' => $request->post('awardImage2'),
	        		'awardImage3' => $request->post('awardImage3'),
	        		'awardImage4' => $request->post('awardImage4') ?? null,
	        		'awardImage5' => $request->post('awardImage5') ?? null,
	        		'sections' => $sectionData
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'home',
	        		'section' => 'about',
				    'content' => json_encode($aboutSection),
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

	public function doUpdateHomeAnnouncement(Request $request) {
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
			    'desktopBanner' => 'required|numeric',
			    'mobileBanner' => 'required|numeric',
			], [
			    // Custom error messages (optional)
			])->setAttributeNames([
			    'status' => 'status',
			    'desktopBanner' => 'desktop banner image',
			    'mobileBanner' => 'mobile banner image',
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

	        	$announcementBanner = [
	        		'status' => $request->post('status'),
	        		'desktopBanner' => $request->post('desktopBanner'),
	        		'mobileBanner' => $request->post('mobileBanner'),
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'home',
	        		'section' => 'announcementBanner',
				    'content' => json_encode($announcementBanner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Announcement banner section has been successfully updated.'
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

	public function doUpdateScripts(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'site_settings')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'headerScripts' => 'sometimes|nullable',
	            'bodyScripts' => 'sometimes|nullable',
	            'footerScripts' => 'sometimes|nullable',
	            'customCss' => 'sometimes|nullable',
	            'customJs' => 'sometimes|nullable',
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

	        	$setting = new SettingModel();

	        	$setting->updateSetting([
				    'header_scripts' => $request->post('headerScripts'),
				    'body_scripts' => $request->post('bodyScripts'),
				    'footer_scripts' => $request->post('footerScripts'),
				    'custom_css' => $request->post('customCss'),
				    'custom_js' => $request->post('customJs'),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Scripts has been successfully updated.'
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

	public function doUpdateSocialIcons(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'site_settings')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'facebookUrl' => 'sometimes|nullable',
	            'twitterUrl' => 'sometimes|nullable',
	            'linkedinUrl' => 'sometimes|nullable',
	            'youtubeUrl' => 'sometimes|nullable',
	            'instagramUrl' => 'sometimes|nullable',
	            'whatsAppUrl' => 'sometimes|nullable',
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

	        	$setting = new SettingModel();

	        	$setting->updateSetting([
				    'facebook_url' => $request->post('facebookUrl'),
				    'twitter_url' => $request->post('twitterUrl'),
				    'linkedin_url' => $request->post('linkedinUrl'),
				    'youtube_url' => $request->post('youtubeUrl'),
				    'instagram_url' => $request->post('instagramUrl'),
				    'whatsapp_url' => $request->post('whatsAppUrl'),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Social icons has been successfully updated.'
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

	public function doUpdateSMTP(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'site_settings')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
	            'emailEncryption' => 'required',
	            'smtpHost' => 'required',
	            'smtpPort' => 'required|numeric',
	            'smtpEmail' => 'required|email',
	            'fromAddress' => 'required|email',
	            'fromName' => 'required',
	            'smtpUsername' => 'required',
	            'smtpPassword' => 'required',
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

	        	$setting = new SettingModel();

	        	$setting->updateSetting([
				    'email_encryption' => $request->post('emailEncryption'),
				    'smtp_host' => $request->post('smtpHost'),
				    'smtp_port' => $request->post('smtpPort'),
				    'smtp_email' => $request->post('smtpEmail'),
				    'from_address' => $request->post('fromAddress'),
				    'from_name' => $request->post('fromName'),
				    'smtp_username' => $request->post('smtpUsername'),
				    'smtp_password' => $request->post('smtpPassword'),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'SMTP configuration has been successfully updated.'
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

	    // Initialize the data structure
	    $data = [
	        'announcementBanner' => $this->getAnnouncementBanner($cms),
	        'banner' => $this->getBanners(),
	        'features' => $this->getFeatures($cms),
	        'products' => $this->getSolutionCategories(),
	        'about' => $this->getAboutData($cms),
	        'projects' => $this->getProjects(),
	        'csr' => $this->getCsrData($cms),
	        'newsroom' => $this->getNewsroomData(),
	        'meta' => getApiMetaData('homepage'),
	        'status' => 200,
	        'message' => 'Data retrieved successfully'
	    ];

	    return response()->json($data);
	}

	private function getBanners() {
	    return BannerModel::where(['isActive' => 1, 'page' => 'home'])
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

	private function getAnnouncementBanner($cms) {
	    $data =  json_decode($cms->getCms('home', 'announcementBanner'));

	    if (empty($data)) {
	        return [];
	    }

	    return [
	        'status' => (int) $data->status,
	        'desktopBanner' => getImg($data->desktopBanner),
	        'mobileBanner' => getImg($data->mobileBanner),
	    ];
	}

	private function getFeatures($cms) {
	    $data =  json_decode($cms->getCms('home', 'features'));

	    if (empty($data)) {
	        return [];
	    }

	    return [
	        'status' => (int) $data->status,
	        'features' => [
	        	[
	        		'title' => $data->title1,
			        'description' => $data->description1,
			        'image' => getImg($data->featureImg1),
	        	],
	        	[
	        		'title' => $data->title2,
			        'description' => $data->description2,
			        'image' => getImg($data->featureImg2),
	        	],
	        	[
	        		'title' => $data->title3,
			        'description' => $data->description3,
			        'image' => getImg($data->featureImg3),
	        	],
	        	[
	        		'title' => $data->title4,
			        'description' => $data->description4,
			        'image' => getImg($data->featureImg4),
	        	]
	        ]
	    ];

	}

	private function getSolutionCategories() {
	    return SolutionCategoryModel::where(['isActive' => 1, 'homepage' => 1])
	        ->orderBy('displayOrder')
	        ->get()
	        ->map(function ($category) {
	            return [
	                'title' => $category->title,
	                'slug' => $category->slug,
	                'externalLink' => $category->externalLink,
	                'shortDescription' => $category->shortDescription,
	                'thumbnail' => getImg($category->homepageImage),
	            ];
	        });
	}

	private function getAboutData($cms) {
	    $aboutData = json_decode($cms->getCms('home', 'about'));

	    if (empty($aboutData)) {
	        return [];
	    }

	    $awardImages = collect([
		    getImg($aboutData->awardImage1),
		    getImg($aboutData->awardImage2),
		    getImg($aboutData->awardImage3),
		    getImg($aboutData->awardImage4),
		    getImg($aboutData->awardImage5),
		])->filter()->values()->all(); // remove null/empty values

	    return [
	        'status' => (int) $aboutData->status,
	        'heading' => $aboutData->heading,
	        'sectionDescription' => $aboutData->sectionDescription,
	        'awardImage1' => getImg($aboutData->awardImage1),
	        'awardImage2' => getImg($aboutData->awardImage2),
	        'awardImage3' => getImg($aboutData->awardImage3),
	        // 'awardImage4' => getImg($aboutData->awardImage4),
	        // 'awardImage5' => getImg($aboutData->awardImage5),
	        'awardImages' => !empty($awardImages) ? $awardImages : null,
	        'sections' => collect($aboutData->sections)->map(function ($section) {
	            return [
	                'name' => $section->name,
	                'description' => $section->description,
	                'image' => getImg($section->sectionImage),
	            ];
	        }),
	    ];
	}

	private function getProjects() {
	    return ProjectModel::where(['isActive' => 1, 'displayOnHome' => 1])
	        ->latest()
	        ->get()
	        ->map(function ($project) {
	            return [
	                'title' => $project->title,
	                'thumbnail' => getImg($project->projectImage),
	            ];
	        });
	}

	private function getCsrData($cms) {
	    $csrData = json_decode($cms->getCms('home', 'csr'));

	    if (empty($csrData)) {
	        return [];
	    }

	    return [
	        'status' => (int) $csrData->status,
	        'heading' => $csrData->heading,
	        'description' => $csrData->description,
	        'image' => getImg($csrData->backgroundImage),
	    ];
	}

	private function getNewsroomData() {
	    $pinNews = NewsroomModel::where(['homepage' => 1, 'isActive' => 1])->first();
	    $recentNewsList = NewsroomModel::where('isActive', 1)->latest('date')->limit(9)->get();

	    return [
	        'pin' => $pinNews ? [
	            'title' => $pinNews->title,
	            'slug' => $pinNews->slug,
	            'shortDescription' => $pinNews->shortDescription,
	            'thumbnail' => getImg($pinNews->pinImage),
	            'link' => $pinNews->link,
	            'date' => date('d-m-Y', strtotime($pinNews->date)),
	        ] : [],
	        'news' => $recentNewsList->map(function ($news) {
	            return [
	                'title' => $news->title,
	                'slug' => $news->slug,
	                'shortDescription' => $news->shortDescription,
	                'thumbnail' => getImg($news->thumbnail),
	                'link' => $news->link,
	                'date' => date('d-m-Y', strtotime($news->date)),
	            ];
	        }),
	    ];
	}

}