<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\SolutionModel;
use App\Models\SolutionCategoryModel;
use App\Models\SolutionSubCategoryModel;
use App\Models\AdvantageModel;
use App\Models\ProjectModel;
use App\Models\TestimonialModel;
use App\Models\ClientModel;
use App\Models\NewsroomModel;
use App\Models\PressReleaseModel;
use App\Models\ResourceLibraryModel;
use App\Models\CmsModel;

class Newsroom extends Controller {	

	public function cms() {
		$cms = new CmsModel();
		$data =  json_decode($cms->getCms('newsroom', 'banner'));

		if (empty($data)) {
			return [];
		}

		$data->status = (int) $data->status;
		$data->desktopBannerImage = getImg($data->desktopBannerImage);
		$data->mobileBannerImage = getImg($data->mobileBannerImage);
		$data->meta = getApiMetaData('newsroomPage');

		// Return the response
	    return response()->json([
	        'data' => $data,
	        'status' => 200,
	        'message' => 'Cms retrieved successfully',
	    ]);

	}

	public function news(Request $request) {
	    
		$page = $request->get('page', 1);
	    $limit = $request->get('limit', 9);
	    $search = $request->get('search');

	    // Base query
	    $query = NewsroomModel::where('isActive', 1);

	    // Apply search filter if provided
	    if (!empty($search)) {
	        $query->where(function ($query) use ($search) {
	            $query->where('newsroom.title', 'like', '%' . $search . '%')
	                  ->orWhere('newsroom.slug', 'like', '%' . $search . '%');
	        });
	    }

	    // Paginate the results
    	// $news = $query->orderBy('id', 'desc')->paginate($limit, ['*'], 'page', $page);
    	$news = $query->orderBy('date', 'desc')->paginate($limit, ['*'], 'page', $page);

    	// Transform the results to include the thumbnail URL
	    $news->getCollection()->transform(function ($news) {
	        $news->thumbnail = getImg($news->thumbnail);
	        $news->pinImage = getImg($news->pinImage);
	        $news->bannerImage = getImg($news->bannerImage);
	        return $news;
	    });

	    return response()->json([
	        'data' => $news->items(),
	        'pagination' => [
	            'total' => $news->total(),
	            'perPage' => $news->perPage(),
	            'currentPage' => $news->currentPage(),
	            'lastPage' => $news->lastPage(),
	            'from' => $news->firstItem(),
	            'to' => $news->lastItem(),
	        ],
	        'status' => 200,
	        'message' => 'News retrieved successfully',
	    ]);

	}

	public function newsDetail($slug) {
		// Fetch the blog post with the given slug
	    $news = NewsroomModel::where(['isActive' => 1, 'slug' => $slug])
	        ->first();

	    // Check if the blog exists
	    if (!$news) {
	        return response()->json([
	            'message' => 'News not found',
	            'status' => 404,
	        ], 404);
	    }

	    // Add the thumbnail URL to the news object
	    $news->thumbnail = getImg($news->thumbnail);
	    $news->pinImage = getImg($news->pinImage);
	    $news->bannerImage = getImg($news->bannerImage);
	    $news->meta = getApiMetaData('newsroom', $news->id);

	    return response()->json([
	        'data' => [
	        	'news' => $news,
	        ],
	        'status' => 200,
	        'message' => 'News retrieved successfully',
	    ]);
	}

	public function pressReleaseOld(Request $request) {
	    
		$page = $request->get('page', 1);
	    $limit = $request->get('limit', 9);
	    $search = $request->get('search');
	    $from = $request->get('from');
	    $to = $request->get('to');

	    // Base query
	    $query = PressReleaseModel::where('isActive', 1);

	    // Apply search filter if provided
	    if (!empty($search)) {
	        $query->where('pressRelease.title', 'like', '%' . $search . '%');
	    }

	    // Apply date range filter if provided
	    if (!empty($from) && !empty($to)) {
	        $query->whereBetween('date', [$from, $to]);
	    } elseif (!empty($from)) {
	        $query->where('date', '>=', $from);
	    } elseif (!empty($to)) {
	        $query->where('date', '<=', $to);
	    }

	    // Paginate the results
    	$pressRelease = $query->orderBy('id', 'desc')->paginate($limit, ['*'], 'page', $page);

    	// Transform the results to include the thumbnail URL
	    $pressRelease->getCollection()->transform(function ($pressRelease) {
	        $pressRelease->pdf = getImg($pressRelease->pdf);
	        return $pressRelease;
	    });

	    return response()->json([
	        'data' => $pressRelease->items(),
	        'pagination' => [
	            'total' => $pressRelease->total(),
	            'perPage' => $pressRelease->perPage(),
	            'currentPage' => $pressRelease->currentPage(),
	            'lastPage' => $pressRelease->lastPage(),
	            'from' => $pressRelease->firstItem(),
	            'to' => $pressRelease->lastItem(),
	        ],
	        'status' => 200,
	        'message' => 'Press release retrieved successfully',
	    ]);

	}

	public function pressRelease(Request $request) {
	    $search = $request->get('search');
	    $from = $request->get('from');
	    $to = $request->get('to');

	    // Base query
	    $query = PressReleaseModel::where('isActive', 1);

	    // Apply search filter if provided
	    if (!empty($search)) {
	        $query->where('title', 'like', '%' . $search . '%');
	    }

	    // Apply date range filter if provided
	    if (!empty($from) && !empty($to)) {
	        $query->whereBetween('date', [$from, $to]);
	    } elseif (!empty($from)) {
	        $query->where('date', '>=', $from);
	    } elseif (!empty($to)) {
	        $query->where('date', '<=', $to);
	    }

	    // Fetch all results and format them
	    $pressReleases = $query->orderBy('date', 'desc')->get()->map(function ($pressRelease) {
	        return [
	            'title' => $pressRelease->title,
	            'date' => $pressRelease->date,
	            'shortDescription' => $pressRelease->shortDescription,
	            'pdf' => getImg($pressRelease->pdf),
	        ];
	    });

	    // Group by Year
	    $groupedData = $pressReleases->groupBy(function ($item) {
	        return date('Y', strtotime($item['date']));
	    });

	    return response()->json([
	        'data' => $groupedData,
	        'status' => 200,
	        'message' => 'Press releases retrieved successfully',
	    ]);
	}

	public function resourceLibrary(Request $request) {
	    
		$page = $request->get('page', 1);
	    $limit = $request->get('limit', 9);
	    $search = $request->get('search');

	    // Base query
	    $query = ResourceLibraryModel::where('isActive', 1);

	    // Apply search filter if provided
	    if (!empty($search)) {
	        $query->where('resourceLibrary.title', 'like', '%' . $search . '%');
	    }

	    // Paginate the results
    	$resourceLibrary = $query->orderBy('id', 'desc')->paginate($limit, ['*'], 'page', $page);

    	// Transform the results to include the thumbnail URL
	    $resourceLibrary->getCollection()->transform(function ($resourceLibrary) {
	        $resourceLibrary->pdf = getImg($resourceLibrary->pdf);
	        $resourceLibrary->thumbnail = getImg($resourceLibrary->thumbnail);
	        return $resourceLibrary;
	    });

	    return response()->json([
	        'data' => $resourceLibrary->items(),
	        'pagination' => [
	            'total' => $resourceLibrary->total(),
	            'perPage' => $resourceLibrary->perPage(),
	            'currentPage' => $resourceLibrary->currentPage(),
	            'lastPage' => $resourceLibrary->lastPage(),
	            'from' => $resourceLibrary->firstItem(),
	            'to' => $resourceLibrary->lastItem(),
	        ],
	        'status' => 200,
	        'message' => 'Resource library retrieved successfully',
	    ]);

	}

}