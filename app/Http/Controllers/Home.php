<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

use Illuminate\Support\Carbon;

use App\Models\AmenityModel;
use App\Models\StateModel;
use App\Models\CityModel;
use App\Models\PropertyCategoryModel;
use App\Models\PropertyTypeModel;
use App\Models\PropertyModel;
use App\Models\ProjectModel;
use App\Models\PropertyDocsModel;
use App\Models\PropertyAmenityModel;
use App\Models\PropertyNeighbourhoodModel;
use App\Models\UserModel;
use App\Models\LeadModel;
use App\Models\BlogModel;
use App\Models\EnquiryModel;
use App\Models\PropertyPageModel;

class Home extends Controller {

	private $status = array();

	public function index(Request $request) {

		$blogs = BlogModel::
		select('blogs.*', 'blogCategory.title as categoryTitle')
		->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
		->latest('blogs.id')
		->where('blogs.isActive', 1)
		->limit(6)
		->get();

		$projects = ProjectModel::where(['status' => 'active', 'displayOnHome' => true])->get();

		$data = [
			'title' => 'Home',
			'blogs' => $blogs,
			'projects' => $projects,
			'page' => $request->path()
		];

		return view('frontend/home', $data);

	}

	public function about(Request $request) {

		$data = [
			'title' => 'About Us',
		];

		return view('frontend/about', $data);

	}

	public function contact(Request $request) {

		$data = [
			'title' => 'Contact Us',
			'page' => $request->path(),
		];

		return view('frontend/contact', $data);

	}

	public function blog(Request $request) {

		$data = [
			'title' => 'Blogs',
		];

		return view('frontend/blog', $data);

	}

	public function blogDetail(Request $request) {

		$data = [
			'title' => 'Blog Detail',
		];

		return view('frontend/blogDetail', $data);

	}

	public function buyProperty(Request $request) {

		$data = [
			'title' => 'Buy a Property',
		];

		return view('frontend/buyProperty', $data);

	}

	public function buyPropertyNew(Request $request) {

		$data = [
			'title' => 'Buy a Property',
		];

		return view('frontend/buyPropertyNew', $data);

	}

	public function listProperty(Request $request) {

		$data = [
			'title' => 'List a Property',
		];

		return view('frontend/listProperty', $data);

	}

	public function mortgageCalculator(Request $request) {

		$data = [
			'title' => 'Mortgage Calculator',
		];

		return view('frontend/mortgageCalculator', $data);

	}

	public function roiCalculator(Request $request) {

		$data = [
			'title' => 'ROI Calculator',
		];

		return view('frontend/roiCalculator', $data);

	}

	public function property(Request $request) {

		$amenities = AmenityModel::where('isActive', true)->get();
		$countryId = 185; //United Arab Emirates
		$cities = CityModel::where(['countryId' => $countryId, 'status' => true])->orderBy('city')->get();
		$propertyTypes = PropertyTypeModel::where('status', true)->orderBy('name')->get();
		$listingType = 'sale';
		
		$propertyCategoryList = PropertyCategoryModel::where(['listingType' => $listingType, 'status' => true])->orderBy('name')->get();

		$data = [
			'title' => 'Property',
			'amenities' => $amenities,
			'cities' => $cities,
			'propertyTypes' => $propertyTypes,
			'editor' => true,
			'propertyCategoryList' => $propertyCategoryList,
		];

		return view('frontend/propertyPage', $data);

	}
	
	public function propertyDetail($citySlug, $propertySlug, Request $request) {

		$property = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		->join('states', 'properties.stateId', '=', 'states.id')
		->join('countries', 'properties.countryId', '=', 'countries.id')
		->join('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
	    ->where('properties.slug', $propertySlug)
	    ->where('cities.slug', $citySlug)
	    ->select('properties.*', 'cities.city', 'states.state', 'countries.country', 'propertyType.name as propertyTypeName', 'propertyCategory.name as propertyTypeCategory')
	    ->first();

		if (empty($property)) {
			return redirect(route('homePage'));	
		}

		$isUserLoggedIn = isUserLoggedIn();
		$adminLoggedIn = adminId();

		// If neither a user nor admin is logged in, and property is hidden
		if ((!$isUserLoggedIn && !$adminLoggedIn) &&
		    ($property->adminStatus === 'pending' || $property->status === 'inactive')) {
		    return redirect()->route('homePage');
		}

		// If a user is logged in but the property is hidden and not theirs
		if ($isUserLoggedIn &&
		    ($property->adminStatus === 'pending' || $property->status === 'inactive') &&
		    $property->userId != isUserLoggedIn('id')) {
		    return redirect()->route('homePage');
		}

		$amenities = PropertyAmenityModel::where('properties_amenity.propertyId', $property->id)->join('amenites', 'properties_amenity.amenityId', '=', 'amenites.id')->where('amenites.isActive', true)->select('amenites.*')->get();

		$propertyGallery = PropertyDocsModel::where('propertyId', $property->id)->whereIn('document', ['image', 'youtubeUrl'])->get()
	    ->map(function ($item) {
	        if ($item->document === 'image') {
	            return [
	                'type' => 'image',
	                // 'src' => url('public/storage/'.$item->path), // convert to full URL
	                'src' => url('public/'.$item->path),
	                'alt' => $item->name,
	            ];
	        } elseif ($item->document === 'youtubeUrl') {
	            return [
	                'type' => 'video',
	                'videoUrl' => $item->path,
	            ];
	        }
	        return null;
	    })->filter();

	    $similarPropertyList = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		->join('states', 'properties.stateId', '=', 'states.id')
		->join('countries', 'properties.countryId', '=', 'countries.id')
		->join('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
	    ->where('properties.cityId', $property->cityId)
	    ->where('properties.status', 'active')
	    ->where('properties.adminStatus', 'approved')
	    ->where('properties.id', '!=', $property->id)
	    ->select('properties.*', 'cities.city', 'states.state', 'countries.country', 'propertyType.name as propertyTypeName', 'propertyCategory.name as propertyTypeCategory', 'cities.slug as citySlug')
	    ->get();

	    $message = 'Hi! 
	    I saw your ad with property reference number '.$property->propertyId.' on property truck. When is it available for viewing? Thanks.';

	    $phoneNumber = '91'.setting('whatsAppNumber');
	    $whatsappUrl = 'https://wa.me/' . $phoneNumber . '?text=' . urlencode($message);

	   	$page = $request->path();

		$data = [
			'title' => $property->title,
			'property' => $property,
			'amenities' => $amenities,
			'galleryItems' => json_encode($propertyGallery),
			'similarPropertyList' => $similarPropertyList,
			'message' => $message,
			'id' => $property->id,
			'page' => $page,
			'enquiryType' => 'property',
			'whatsappUrl' => $whatsappUrl,
		];

		return view('frontend/propertyDetailPage', $data);

	}

	public function propertyListingPage($slug, Request $request) {

		$propertyPage = PropertyPageModel::where(['slug' => $slug, 'status' => 'active'])->first();
		
		if (empty($propertyPage)) {
			return redirect(route('homePage'));
		}

		$selCity = $request->query('city');
		$selLocation = $request->query('location');
		$selPropType = $request->query('type');

		$propertyIds = json_decode($propertyPage->properties);

		// $propertyList = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		// ->join('states', 'properties.stateId', '=', 'states.id')
		// ->join('countries', 'properties.countryId', '=', 'countries.id')
		// ->join('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		// ->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		// ->whereIn('properties.id', $propertyIds)
		// ->where('properties.status', 'active')
		// ->where('properties.adminStatus', 'approved')
	    // ->select('properties.*', 'cities.city', 'states.state', 'countries.country', 'propertyType.name as propertyTypeName', 'propertyCategory.name as propertyTypeCategory', 'cities.slug as citySlug')->paginate(10);

	    $propertyQuery = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
		    ->join('states', 'properties.stateId', '=', 'states.id')
		    ->join('countries', 'properties.countryId', '=', 'countries.id')
		    ->join('propertyType', 'properties.propertyType', '=', 'propertyType.id')
		    ->join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
		    ->whereIn('properties.id', $propertyIds)
		    ->where('properties.status', 'active')
		    ->where('properties.adminStatus', 'approved');

		if ($selCity) {
		    $propertyQuery->where('cities.slug', $selCity);
		}

		if ($selLocation) {
		    $propertyQuery->where('properties.propertyLocation', 'like', "%$selLocation%");
		}

		if ($selPropType) {
		    $propertyQuery->where('propertyType.slug', $selPropType);
		}

		$propertyList = $propertyQuery->select(
		        'properties.*',
		        'cities.city',
		        'states.state',
		        'countries.country',
		        'propertyType.name as propertyTypeName',
		        'propertyCategory.name as propertyTypeCategory',
		        'cities.slug as citySlug'
		    )
		    ->paginate(10)
		    ->appends($request->query());

		if (!$propertyList->count()) {
			return redirect(route('homePage'));	
		}

		$filterCityList = PropertyModel::join('cities', 'properties.cityId', '=', 'cities.id')
	        ->whereIn('properties.id', $propertyIds)
	        ->where('properties.status', 'active')
	        ->where('properties.adminStatus', 'approved')
	        ->select('cities.*')
	        ->distinct()
	        ->orderBy('cities.city', 'asc')
	        ->get();

	    $filterPropCatList = PropertyModel::join('propertyCategory', 'properties.propertyCategory', '=', 'propertyCategory.id')
	        ->whereIn('properties.id', $propertyIds)
	        ->where('properties.status', 'active')
	        ->where('properties.adminStatus', 'approved')
	        ->select('propertyCategory.*')
	        ->distinct()
	        ->orderBy('propertyCategory.name', 'asc')
	        ->get();

	    $filterPropTypeList = PropertyModel::join('propertyType', 'properties.propertyType', '=', 'propertyType.id')
	        ->whereIn('properties.id', $propertyIds)
	        ->where('properties.status', 'active')
	        ->where('properties.adminStatus', 'approved')
	        ->select('propertyType.*')
	        ->distinct()
	        ->orderBy('propertyType.name', 'asc')
	        ->get();

		$data = [
			'title' => $propertyPage->title,
			'page' => $request->path(),
			'propertyList' => $propertyList,
			'filterCityList' => $filterCityList,
	        'filterPropCatList' => $filterPropCatList,
	        'filterPropTypeList' => $filterPropTypeList,

	        'selCity' => $selCity,
		    'selLocation' => $selLocation,
		    'selPropType' => $selPropType,
		];

		return view('frontend/propertyListingPage', $data);

	}

	public function projectDetail($slug) {

		$project = ProjectModel::where(['slug' => $slug, 'status' => 'active'])->first();

		if (empty($project)) {
			return redirect(route('homePage'));	
		}

		$amenitySection = json_decode($project->amenitySection);
		$selectedAmenityIds = json_decode($project->amenitySection)->amenities ?? [];
		$amenityList = [];

		if (!empty($selectedAmenityIds)) {
		    $amenityList = AmenityModel::whereIn('id', $selectedAmenityIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $selectedAmenityIds) . ")")
		        ->get();
		}

		$aboutSection = json_decode($project->aboutSection);
		$locationSection = json_decode($project->locationSection);
		$videoSection = json_decode($project->videoSection);
		$gallerySection = json_decode($project->gallerySection);

		$data = array(
			'title' => $project->title,
			'project' => $project,

			'aboutSection' => $aboutSection,
			'amenitySection' => $amenitySection,
			'amenityList' => $amenityList,

			'locationSection' => $locationSection,
			'videoSection' => $videoSection,
			'gallerySection' => $gallerySection,
			
		);

		return view('frontend/projectDetailPage', $data);

	}

	public function thankyou(Request $request) {

		$data = [
			'title' => 'Thank You',
		];

		return view('frontend/thankyouPage', $data);

	}

	public function forgotPassword(Request $request) {

		if (isUserLoggedIn()) {
    		return redirect(route('homePage'));
    	}

		$data = [
			'title' => 'Forgot Password',
		];

		return view('frontend/forgotPassword', $data);

	}

	public function resetPassword($token, Request $request) {

    	if (isUserLoggedIn()) {
    		return redirect(route('homePage'));
    	}

		//check if token exit
		$getUser = UserModel::where(['token' => $token, 'status' => true])->first();

		if (!empty($getUser)) {
			
			if (Carbon::parse($getUser->tokenExpiry)->isPast()) {
	            return redirect(route('homePage'))->with('error', 'The reset link has expired.');
	        }

		    $data = [
				'title' => 'Reset Password',
				'user' => $getUser
			];

			return view('frontend/resetPassword', $data);
			
		}

		return redirect(route('homePage'));
		
	}

	public function enquiryForm(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
				'message' => 'required',
				'name' => 'required',
			    'email' => 'required|email',
			    'phone' => 'required|numeric',
			    'page' => 'required',
			    'enquiryType' => 'required|in:property,project',
			    'id' => 'required'
			]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	$obj = [
	        		'propertyId' => $request->post('id'),
	        		'enquiryType' => $request->post('enquiryType'),
	        		'page' => $request->post('page'),
	        		'name' => $request->post('name'),
	        		'email' => $request->post('email'),
	        		'phone' => $request->post('phone'),
	        		'message' => $request->post('message'),
	        	];

	        	LeadModel::create($obj);

	        	return response()->json([
		            'status' => true,
		            'msg' => 'Thank you for enquire us. One of our expert will contact you shortly.',
		        ]);

	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}

	public function contactForm(Request $request) {

		if ($request->ajax()) {

			$validator = Validator::make($request->post(), [
				'name' => 'required',
			    'email' => 'required|email',
			    'phone' => 'required|numeric',
			    'message' => 'required',
			    'page' => 'required',
			]);

	        if ($validator->fails()) {
	            
	            $errors = $validator->errors()->getMessages();

				return response()->json([
					'status' => false,
					'error' => 'field',
					'errors' => $errors,
					'msg' => 'Validation failed'
				]);

	        } else {

	        	$obj = [
	        		'page' => $request->post('page') == '/'? 'home':$request->post('page'),
	        		'name' => $request->post('name'),
	        		'email' => $request->post('email'),
	        		'phone' => $request->post('phone'),
	        		'message' => $request->post('message'),
	        	];

	        	EnquiryModel::create($obj);

	        	return response()->json([
		            'status' => true,
		            'msg' => 'Thank you for enquire us. One of our expert will contact you shortly.',
		        ]);

	        }

		}

		return response()->json([
			'status' => false,
			'error' => 'final',
			'msg' => 'Something went wrong'
		]);

	}	

}