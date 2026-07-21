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

use App\Models\AdminModel;
use App\Models\CmsModel;
use App\Models\GovernanceModel;
use App\Models\GovernanceCategoryModel;

class InvestorPage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'investorPage')){
			return redirect(route('adminDashboard'));
		}

		$adminId = adminId();
		$cms = new CmsModel();
		$banner = $cms->getCms('investor', 'banner');
		$financialInfo = $cms->getCms('investor', 'financialInfo');
		$insight = $cms->getCms('investor', 'insights');
		$governance= $cms->getCms('investor', 'governance');

		// echo "<pre>";
		// print_r($financialInfo);
		// die();

		$adminData = AdminModel::where('id', $adminId)->first();

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'Investor Page',
			'pageTitle' => 'Investor Page',
			'menu' => 'investor-page',
			'allowMedia' => true,
			'banner' => json_decode($banner),
			'financialInfo' => json_decode($financialInfo),
			'insights' => json_decode($insight),
			'governance' => json_decode($governance),
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('investorPage'),
		);
		
		return view('admin/cms/investorPage', $data);

	}

	public function doUpdateBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'investorPage')){
				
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
	        		'page' => 'investor',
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

	public function doUpdateInvestorFinancialInfo(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'investorPage')){
				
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
			    'standaloneStatus' => 'required|numeric|in:0,1',
			    'standaloneHeading' => 'required',
			    
			    'standaloneTitle1' => 'required',
			    'standaloneDescription1' => 'required',
			    'standaloneImage1' => 'required|numeric',
			    'standaloneHoverImage1' => 'required|numeric',

			    'standaloneTitle2' => 'required',
			    'standaloneDescription2' => 'required',
			    'standaloneImage2' => 'required|numeric',
			    'standaloneHoverImage2' => 'required|numeric',

			    'standaloneTitle3' => 'required',
			    'standaloneDescription3' => 'required',
			    'standaloneImage3' => 'required|numeric',
			    'standaloneHoverImage3' => 'required|numeric',

			    'standaloneTitle4' => 'required',
			    'standaloneDescription4' => 'required',
			    'standaloneImage4' => 'required|numeric',
			    'standaloneHoverImage4' => 'required|numeric',

			    'consolidatedStatus' => 'required|numeric|in:0,1',
			    'consolidatedHeading' => 'required',

			    'consolidatedTitle1' => 'required',
			    'consolidatedDescription1' => 'required',
			    'consolidatedImage1' => 'required|numeric',
			    'consolidatedHoverImage1' => 'required|numeric',

			    'consolidatedTitle2' => 'required',
			    'consolidatedDescription2' => 'required',
			    'consolidatedImage2' => 'required|numeric',
			    'consolidatedHoverImage2' => 'required|numeric',

			    'consolidatedTitle3' => 'required',
			    'consolidatedDescription3' => 'required',
			    'consolidatedImage3' => 'required|numeric',
			    'consolidatedHoverImage3' => 'required|numeric',

			    'consolidatedTitle4' => 'required',
			    'consolidatedDescription4' => 'required',
			    'consolidatedImage4' => 'required|numeric',
			    'consolidatedHoverImage4' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'standaloneStatus' => 'status',
			    'standaloneHeading' => 'heading',
			    'standaloneTitle1' => 'title',
			    'standaloneDescription1' => 'description',
			    'standaloneImage1' => 'image',
			    'standaloneHoverImage1' => 'image',

			    'standaloneTitle2' => 'title',
			    'standaloneDescription2' => 'description',
			    'standaloneImage2' => 'image',
			    'standaloneHoverImage2' => 'image',

			    'standaloneTitle3' => 'title',
			    'standaloneDescription3' => 'description',
			    'standaloneImage3' => 'image',
			    'standaloneHoverImage3' => 'image',

			    'standaloneTitle4' => 'title',
			    'standaloneDescription4' => 'description',
			    'standaloneImage4' => 'image',
			    'standaloneHoverImage4' => 'image',

			    'consolidatedStatus' => 'status',
			    'consolidatedHeading' => 'heading',

			    'consolidatedTitle1' => 'title',
			    'consolidatedDescription1' => 'description',
			    'consolidatedImage1' => 'image',
			    'consolidatedHoverImage1' => 'image',

			    'consolidatedTitle2' => 'title',
			    'consolidatedDescription2' => 'description',
			    'consolidatedImage2' => 'image',
			    'consolidatedHoverImage2' => 'image',

			    'consolidatedTitle3' => 'title',
			    'consolidatedDescription3' => 'description',
			    'consolidatedImage3' => 'image',
			    'consolidatedHoverImage3' => 'image',

			    'consolidatedTitle4' => 'title',
			    'consolidatedDescription4' => 'description',
			    'consolidatedImage4' => 'image',
			    'consolidatedHoverImage4' => 'image',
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

	        	$financialInfo = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'standalone' => [
	        			'status' => $request->post('standaloneStatus'),
	        			'heading' => $request->post('standaloneHeading'),
	        			'title1' => $request->post('standaloneTitle1'),
	        			'description1' => $request->post('standaloneDescription1'),
	        			'image1' => $request->post('standaloneImage1'),
	        			'hoverImage1' => $request->post('standaloneHoverImage1'),

	        			'title2' => $request->post('standaloneTitle2'),
	        			'description2' => $request->post('standaloneDescription2'),
	        			'image2' => $request->post('standaloneImage2'),
	        			'hoverImage2' => $request->post('standaloneHoverImage2'),

	        			'title3' => $request->post('standaloneTitle3'),
	        			'description3' => $request->post('standaloneDescription3'),
	        			'image3' => $request->post('standaloneImage3'),
	        			'hoverImage3' => $request->post('standaloneHoverImage3'),

	        			'title4' => $request->post('standaloneTitle4'),
	        			'description4' => $request->post('standaloneDescription4'),
	        			'image4' => $request->post('standaloneImage4'),
	        			'hoverImage4' => $request->post('standaloneHoverImage4'),
	        		],
	        		'consolidated' => [
	        			'status' => $request->post('consolidatedStatus'),
	        			'heading' => $request->post('consolidatedHeading'),
	        			
	        			'title1' => $request->post('consolidatedTitle1'),
	        			'description1' => $request->post('consolidatedDescription1'),
	        			'image1' => $request->post('consolidatedImage1'),
	        			'hoverImage1' => $request->post('consolidatedHoverImage1'),

	        			'title2' => $request->post('consolidatedTitle2'),
	        			'description2' => $request->post('consolidatedDescription2'),
	        			'image2' => $request->post('consolidatedImage2'),
	        			'hoverImage2' => $request->post('consolidatedHoverImage2'),

	        			'title3' => $request->post('consolidatedTitle3'),
	        			'description3' => $request->post('consolidatedDescription3'),
	        			'image3' => $request->post('consolidatedImage3'),
	        			'hoverImage3' => $request->post('consolidatedHoverImage3'),

	        			'title4' => $request->post('consolidatedTitle4'),
	        			'description4' => $request->post('consolidatedDescription4'),
	        			'image4' => $request->post('consolidatedImage4'),
	        			'hoverImage4' => $request->post('consolidatedHoverImage4'),
	        		]
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'investor',
	        		'section' => 'financialInfo',
				    'content' => json_encode($financialInfo),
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

	public function doUpdateInvestorInsight(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'investorPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'sometimes|nullable',
			    'insightTitle1' => 'required',
			    'insightLink1' => 'required',
			    'insightImage1' => 'required|numeric',

			    'insightTitle2' => 'required',
			    'insightLink2' => 'required',
			    'insightImage2' => 'required|numeric',

			    'insightTitle3' => 'required',
			    'insightLink3' => 'required',
			    'insightImage3' => 'required|numeric',
			], [
			])->setAttributeNames([
			    'insightTitle1' => 'title',
			    'insightLink1' => 'link',
			    'insightImage1' => 'image',

			    'insightTitle2' => 'title',
			    'insightLink2' => 'link',
			    'insightImage2' => 'image',

			    'insightTitle3' => 'title',
			    'insightLink3' => 'link',
			    'insightImage3' => 'image',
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

	        	$insights = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'insight' => [
	        			'title1' => $request->post('insightTitle1'),
	        			'link1' => $request->post('insightLink1'),
	        			'image1' => $request->post('insightImage1'),

	        			'title2' => $request->post('insightTitle2'),
	        			'link2' => $request->post('insightLink2'),
	        			'image2' => $request->post('insightImage2'),

	        			'title3' => $request->post('insightTitle3'),
	        			'link3' => $request->post('insightLink3'),
	        			'image3' => $request->post('insightImage3'),
	        		],
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'investor',
	        		'section' => 'insights',
				    'content' => json_encode($insights),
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

	public function doUpdateInvestorGovernance(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'investorPage')){
				
				$this->status = array(
					'error' => true,
					'eType' => 'final',
					'msg' => 'Permission Denied.'
				);

				return json_encode($this->status);

			}

			$validator = Validator::make($request->post(), [
				'status' => 'required|numeric|in:0,1',
			    'heading' => 'sometimes|nullable',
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

	        	$governance = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'investor',
	        		'section' => 'governance',
				    'content' => json_encode($governance),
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

	    // $data = json_decode($cms->getCms('investor', 'insights'), true) ?? [];
	    // echo "<pre>";
	    // print_r($data);
	    // die();

	    // // Initialize the data structure
	    $data = [
	        'banner' => $this->getBanner($cms),
	        'financialInfo' => $this->getFinancialInfo($cms),
	        'insights' => $this->getInsight($cms),
	        'governance' => $this->getGovernanceInfo($cms),
	        'meta' => getApiMetaData('investorPage'),
	    ];

	    return response()->json($data);
	}

	private function getBanner($cms) {
	    $data = json_decode($cms->getCms('investor', 'banner'), true) ?? [];
	    $data['status'] = (int) $data['status'];
	    $data['desktopBannerImage'] = getImg($data['desktopBannerImage']);
	    $data['mobileBannerImage'] = getImg($data['mobileBannerImage']);
	    return $data;
	}

	private function getFinancialInfo($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('investor', 'financialInfo', true)) ?? (object) [];

	    // Ensure status is an integer
	    $data->status = (int) ($data->status ?? 0);

	    // Function to format standalone and consolidated data
	    $formatData = function($type) use ($data) {
	        return [
	            'status' => (int) ($data->$type->status ?? 0),
	            'heading' => $data->$type->heading ?? '',
	            'data' => array_map(function($index) use ($data, $type) {
	                return [
	                    'title' => $data->$type->{"title$index"} ?? '',
	                    'description' => $data->$type->{"description$index"} ?? '',
	                    'image' => getImg($data->$type->{"image$index"} ?? ''),
	                    'hoverImage' => getImg($data->$type->{"hoverImage$index"} ?? ''),
	                ];
	            }, range(1, 4))
	        ];
	    };

	    // Format standalone and consolidated data
	    $data->standalone = $formatData('standalone');
	    $data->consolidated = $formatData('consolidated');

	    return $data; // Return the modified data
	}

	private function getInsight($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('investor', 'insights', true)) ?? (object) [];

	    // Ensure status is an integer
	    $data->status = (int) ($data->status ?? 0);

	    // Function to format standalone and consolidated data
	    $formatData = function($type) use ($data) {
	        return array_map(function($index) use ($data, $type) {
	                return [
	                    'title' => $data->$type->{"title$index"} ?? '',
	                    'link' => $data->$type->{"link$index"} ?? '',
	                    'image' => getImg($data->$type->{"image$index"} ?? ''),
	                ];
	            }, range(1, 3));
	    };

	    // Format standalone and consolidated data
	    $data->insight = $formatData('insight');

	    return $data; // Return the modified data
	}

	private function getGovernanceInfo($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('investor', 'governance', true)) ?? (object) [];

	    if (!empty($data)) {
	    	$data->status = (int) $data->status;
	    }

	    //category
	    $governanceCategory = GovernanceModel::select('governanceCategory.id', 'governanceCategory.title')
	    ->join('governanceCategory', 'governance.category', '=', 'governanceCategory.id')
	    ->where('governance.isActive', 1)
	    ->groupBy('governance.category') // Ensure it matches the selected column
	    ->get();

	    $data->category = $governanceCategory;

	    //data
	    // $governanceData = GovernanceModel::select('governance.*', 'governanceCategory.title as categoryTitle')
	    // ->join('governanceCategory', 'governance.category', '=', 'governanceCategory.id')
	    // ->where('governance.isActive', 1)
	    // ->latest('governance.id')
	    // ->groupBy('governance.category') // Ensure it matches the selected column
	    // ->get();

	    $governanceData = GovernanceModel::select('governance.*', 'governanceCategory.title as categoryTitle')
		    ->join('governanceCategory', 'governance.category', '=', 'governanceCategory.id')
		    ->where('governance.isActive', 1)
		    ->orderBy('governance.id', 'desc') // Sort by latest ID
		    ->get();

		// Group governance data by categoryTitle
		$groupedGovernanceData = $governanceData->groupBy('categoryTitle')->map(function ($items) {
		    return $items->map(function ($item) {
		        return [
		            'id' => $item->id,
		            'title' => $item->title,
		            'category' => $item->category,
		            'page' => $item->page,
		            'link' => $item->link,
		            'isActive' => $item->isActive,
		            'categoryTitle' => $item->categoryTitle,
		        ];
		    });
		});

	    //$data->data = $governanceData;
	    $data->data = $groupedGovernanceData;

	    return $data; // Return the modified data
	}

}