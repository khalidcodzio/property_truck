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
use App\Models\OurValueModel;
use App\Models\CmsModel;
use App\Models\TestimonialModel;

class LifePage extends Controller {

	private $status = array();

	public function index(Request $request) {

		if (!can('read', 'lifePage')){
			return redirect(route('adminDashboard'));
		}

		$cms = new CmsModel();
		$banner = $cms->getCms('life', 'banner');
		$foundation = $cms->getCms('life', 'foundation');
		$people = $cms->getCms('life', 'peopleAtBirulaNu');
		$employees = $cms->getCms('life', 'employees');
		$ourValues = OurValueModel::where('isActive', 1)->latest()->get();

		$selectedTestimonialIds = json_decode($cms->getCms('life', 'employees'))->testimonials ?? [];
		$testimonials = !empty($selectedTestimonialIds) ? 
		    TestimonialModel::whereIn('id', $selectedTestimonialIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedTestimonialIds) . ")")
		        ->get() : [];

		$adminLogo = "../public/backend/media/svg/avatars/blank.svg";
		
		$data = array(
			'title' => 'People Page',
			'pageTitle' => 'People Page',
			'menu' => 'lifePage',
			'allowMedia' => true,
			'editor' => true,
			'banner' => json_decode($banner),
			'foundation' => json_decode($foundation),
			'people' => json_decode($people),
			'employees' => json_decode($employees),
			'testimonialList' => $testimonials,
			'ourValues' => $ourValues,
			'adminLogo' => $adminLogo,
			'metaData' => getMetaData('lifePage'),
		);
		
		return view('admin/cms/lifePage', $data);

	}

	public function doUpdateLifeBanner(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'lifePage')){
				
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
	        		'page' => 'life',
	        		'section' => 'banner',
				    'content' => json_encode($banner),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Life page banner information has been successfully updated.'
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

	public function doUpdateLifeFoundation(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'lifePage')){
				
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
			    'foundationDescription' => 'sometimes|nullable',

			    'insightTitle1' => 'sometimes|nullable',
			    'insightDescription1' => 'sometimes|nullable',
			    'insightImage1' => 'sometimes|nullable|numeric',

			    'insightTitle2' => 'sometimes|nullable',
			    'insightDescription2' => 'sometimes|nullable',
			    'insightImage2' => 'sometimes|nullable|numeric',

			    'insightTitle3' => 'sometimes|nullable',
			    'insightDescription3' => 'sometimes|nullable',
			    'insightImage3' => 'sometimes|nullable|numeric',

			    'insightTitle4' => 'sometimes|nullable',
			    'insightDescription4' => 'sometimes|nullable',
			    'insightImage4' => 'sometimes|nullable|numeric',

			    'insightTitle5' => 'sometimes|nullable',
			    'insightDescription5' => 'sometimes|nullable',
			    'insightImage5' => 'sometimes|nullable|numeric',

			    'insightTitle6' => 'sometimes|nullable',
			    'insightDescription6' => 'sometimes|nullable',
			    'insightImage6' => 'sometimes|nullable|numeric',
			], [
			])->setAttributeNames([
				'foundationDescription' => 'description',

			    'insightTitle1' => 'title',
			    'insightDescription1' => 'description',
			    'insightImage1' => 'image',

			    'insightTitle2' => 'title',
			    'insightDescription2' => 'description',
			    'insightImage2' => 'image',

			    'insightTitle3' => 'title',
			    'insightDescription3' => 'description',
			    'insightImage3' => 'image',

			    'insightTitle4' => 'title',
			    'insightDescription4' => 'description',
			    'insightImage4' => 'image',

			    'insightTitle5' => 'title',
			    'insightDescription5' => 'description',
			    'insightImage5' => 'image',

			    'insightTitle6' => 'title',
			    'insightDescription6' => 'description',
			    'insightImage6' => 'image',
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

	        	$foundation = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'description' => $request->post('foundationDescription'),

	        		'insightTitle1' => $request->post('insightTitle1'),
				    'insightDescription1' => $request->post('insightDescription1'),
				    'insightImage1' => $request->post('insightImage1'),

				    'insightTitle2' => $request->post('insightTitle2'),
				    'insightDescription2' => $request->post('insightDescription2'),
				    'insightImage2' => $request->post('insightImage2'),

				    'insightTitle3' => $request->post('insightTitle3'),
				    'insightDescription3' => $request->post('insightDescription3'),
				    'insightImage3' => $request->post('insightImage3'),

				    'insightTitle4' => $request->post('insightTitle4'),
				    'insightDescription4' => $request->post('insightDescription4'),
				    'insightImage4' => $request->post('insightImage4'),

				    'insightTitle5' => $request->post('insightTitle5'),
				    'insightDescription5' => $request->post('insightDescription5'),
				    'insightImage5' => $request->post('insightImage5'),

				    'insightTitle6' => $request->post('insightTitle6'),
				    'insightDescription6' => $request->post('insightDescription6'),
				    'insightImage6' => $request->post('insightImage6'),
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'life',
	        		'section' => 'foundation',
				    'content' => json_encode($foundation),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Life page section information has been successfully updated.'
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
	
	public function doUpdateLifePeople(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'lifePage')){
				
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

			    'cultureHeading' => 'required',
			    'cultureTitle' => 'required',
			    'cultureImage' => 'required|numeric',
			    // 'cultureValues' => 'required|array|min:1',
			    'cultureValues' => 'sometimes|nullable',
			    'cultureDescription' => 'sometimes|nullable',

			    'benefitsHeading' => 'required',
			    'benefitsTitle' => 'required',
			    'benefitsImage' => 'required|numeric',
			    // 'benefitsValues' => 'required|array|min:1',
			    'benefitsValues' => 'sometimes|nullable',
			    'benefitsDescription' => 'sometimes|nullable',

			    'leadershipHeading' => 'required',
			    'leadershipTitle' => 'required',
			    'leadershipImage' => 'required|numeric',
			    // 'leadershipValues' => 'required|array|min:1',
			    'leadershipValues' => 'sometimes|nullable',
			    'leadershipDescription' => 'sometimes|nullable',

			    'diversityHeading' => 'required',
			    'diversityTitle' => 'required',
			    'diversityImage' => 'required|numeric',
			    // 'diversityValues' => 'required|array|min:1',
			    'diversityValues' => 'sometimes|nullable',
			    'diversityDescription' => 'sometimes|nullable',
			], [
			])->setAttributeNames([
			    'cultureHeading' => 'heading',
			    'cultureTitle' => 'title',
			    'cultureImage' => 'image',
			    'culterValues' => 'values',
			    'cultureDescription' => 'description',

			    'benefitsHeading' => 'heading',
			    'benefitsTitle' => 'title',
			    'benefitsImage' => 'image',
			    'benefitsValues' => 'values',
			    'benefitsDescription' => 'description',

			    'leadershipHeading' => 'heading',
			    'leadershipTitle' => 'title',
			    'leadershipImage' => 'image',
			    'leadershipValues' => 'values',
			    'leadershipDescription' => 'description',

			    'diversityHeading' => 'heading',
			    'diversityTitle' => 'title',
			    'diversityImage' => 'image',
			    'diversityValues' => 'values',
			    'diversityDescription' => 'description',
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
	        		'heading' => $request->post('heading'),
	        		'title' => $request->post('title'),

	        		'culture' => [
	        			'heading' => $request->post('cultureHeading'),
	        			'title' => $request->post('cultureTitle'), 
	        			'values' => $request->post('cultureValues'), 
	        			'image' => $request->post('cultureImage'),
	        			'description' => $request->post('cultureDescription'),
	        		],

	        		'benefits' => [
	        			'heading' => $request->post('benefitsHeading'),
	        			'title' => $request->post('benefitsTitle'), 
	        			'values' => $request->post('benefitsValues'), 
	        			'image' => $request->post('benefitsImage'),
	        			'description' => $request->post('benefitsDescription'),
	        		],

	        		'leadership' => [
	        			'heading' => $request->post('leadershipHeading'),
	        			'title' => $request->post('leadershipTitle'), 
	        			'values' => $request->post('leadershipValues'), 
	        			'image' => $request->post('leadershipImage'),
	        			'description' => $request->post('leadershipDescription'),
	        		],

	        		'diversity' => [
	        			'heading' => $request->post('diversityHeading'),
	        			'title' => $request->post('diversityTitle'), 
	        			'values' => $request->post('diversityValues'), 
	        			'image' => $request->post('diversityImage'),
	        			'description' => $request->post('diversityDescription'),
	        		],
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'life',
	        		'section' => 'peopleAtBirulaNu',
				    'content' => json_encode($data),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Life page section information has been successfully updated.'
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

	public function doUpdateLifeEmployee(Request $request) {
		if ($request->ajax()) {

			if (!can('update', 'lifePage')){
				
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
			    'buttonName' => 'sometimes|nullable',
			    'buttonLink' => 'sometimes|nullable',
			    'employeeTitle' => 'required',
			    'employeeTitle.*' => 'required',

			    'employeeVideo' => 'required',
			    'employeeVideo.*' => 'required',

			    'testimonials' => 'sometimes|nullable|array|min:1',
			], [
			])->setAttributeNames([
			    'buttonName' => 'button name',
			    'buttonLink' => 'button link',
			    'employeeTitle' => 'title',
			    'employeeTitle.*' => 'title',
			    'employeeVideo' => 'video',
			    'employeeVideo.*' => 'video',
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

	        	$employees = [];
	        	$employeeTitle = $request->post('employeeTitle');
	        	$employeeVideo = $request->post('employeeVideo');

	        	for ($i=0; $i < count($employeeTitle); $i++) { 
	        		$employees[$i] = [
	        			'title' => $employeeTitle[$i],
	        			'video' => $employeeVideo[$i],
	        		];
	        	}

	        	$data = [
	        		'status' => $request->post('status'),
	        		'heading' => $request->post('heading'),
	        		'buttonName' => $request->post('buttonName'),
	        		'buttonLink' => $request->post('buttonLink'),
	        		'employees' => $employees,
	        		'testimonials' => $request->post('testimonials') ?? null,
	        	];

	        	$cms = new CmsModel();

	        	$cms->updateCms((object)[
	        		'admin_id' => adminId(),
	        		'page' => 'life',
	        		'section' => 'employees',
				    'content' => json_encode($data),
				]);
	        	
	        	$this->status = array(
					'error' => false,
					'msg' => 'Life page section information has been successfully updated.'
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
	        'foundation' => $this->foundation($cms),
	        'peopleAtBirulaNu' => $this->peopleAtBirulaNu($cms),
	        'employees' => $this->getEmployees($cms),
	        'meta' => getApiMetaData('lifePage'),
	    ];

	    return response()->json($data);
	}

	private function getBanner($cms) {
	    $data = json_decode($cms->getCms('life', 'banner'), true) ?? [];
	    $data['status'] = (int) $data['status'];
	    $data['desktopBannerImage'] = getImg($data['desktopBannerImage']);
	    $data['mobileBannerImage'] = getImg($data['mobileBannerImage']);
	    return $data;
	}

	private function foundation($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('life', 'foundation', true)) ?? (object) [];

	    // Function to generate insight data dynamically
	    // $generateInsightData = function($data) {
	    //     return array_map(function($index) use ($data) {
	    //         return [
	    //             'title' => $data->{"insightTitle$index"} ?? '',
	    //             'description' => $data->{"insightDescription$index"} ?? '',
	    //             'image' => getImg($data->{"insightImage$index"} ?? ''),
	    //         ];
	    //     }, range(1, 6)); // Generate data for 6 insights
	    // };

	    $generateInsightData = function ($data) {
		    return array_values(array_filter(array_map(function ($index) use ($data) {
		        $title = $data->{"insightTitle$index"} ?? '';
		        $description = $data->{"insightDescription$index"} ?? '';
		        $image = getImg($data->{"insightImage$index"} ?? '');

		        // Exclude if all three fields are empty
		        if (empty($title) && empty($description) && empty($image)) {
		            return null;
		        }

		        return [
		            'title' => $title,
		            'description' => $description,
		            'image' => $image,
		        ];

		    }, range(1, 6))));
		};

	    // Build the new data structure
	    $newData = [
	        'status' => (int) ($data->status ?? 0),
	        'heading' => $data->heading ?? '',
	        'description' => $data->description ?? '',
	        'insight' => $generateInsightData($data),
	    ];

	    return $newData; // Return the modified data
	}

	private function peopleAtBirulaNu($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('life', 'peopleAtBirulaNu', true)) ?? (object) [];

	    // Function to fetch and format values for a given type
	    $fetchAndFormatValues = function($type) use ($data) {
	        $values = OurValueModel::whereIn('id', $data->$type->values ?? [])
	            ->where('isActive', 1)
	            ->get()
	            ->map(function ($item) {
	                return [
	                    'title' => $item->title,
	                    'description' => $item->description,
	                    'image' => getImg($item->image),
	                ];
	            });

	        $data->$type->values = $values;
	        $data->$type->image = getImg($data->$type->image ?? '');

	        return $data->$type;
	    };

	    // Define the types to process
	    $types = ['culture', 'benefits', 'leadership', 'diversity'];

	    // Process each type
	    foreach ($types as $type) {
	        $data->$type = $fetchAndFormatValues($type);
	    }

	    return $data;
	}

	private function getEmployees($cms) {
	    // Fetch and decode the CMS data
	    $data = json_decode($cms->getCms('life', 'employees', true)) ?? (object) [];

	    if (!empty($data->testimonials)) {
	    	
	    	$testimonialIds = $data->testimonials;

		    $data->testimonials = TestimonialModel::where('isActive', true)
		        ->whereIn('id', $testimonialIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $testimonialIds) . ")")
		        ->get()
		        ->map(function ($testimonial) {
		            return [
		                'type' => $testimonial->type,
		                'name' => $testimonial->name,
		                'designation' => $testimonial->designation,
		                'video' => $testimonial->iframe,
		                'image' => getImg($testimonial->image),
		            ];
		        });

	    }

	    return $data;
	}

}