<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\BlogModel;
use App\Models\BlogCategoryModel;
use App\Models\CmsModel;

class Blog extends Controller {

	public function cms() {
		$cms = new CmsModel();
		$data = json_decode($cms->getCms('blog', 'banner')) ?? (object) [];

		if (empty($data)) {
			return response()->json([
		        'data' => [],
		        'status' => 200,
		        'message' => 'Blog cms retrieved successfully',
		    ]);
		}

		$data->status = (int) $data->status;
		$data->commitment->status = (int) $data->commitment->status;
		$data->desktopBannerImage = getImg($data->desktopBannerImage);
		$data->mobileBannerImage = getImg($data->mobileBannerImage);
		$data->commitment->image = getImg($data->commitment->image);
		$data->meta = getApiMetaData('blogPage');

		return response()->json([
	        'data' => $data,
	        'status' => 200,
	        'message' => 'Blog cms retrieved successfully',
	    ]);
	}

	public function list(Request $request) {

		//cms

		$cms = new CmsModel();
		$blogCms = json_decode($cms->getCms('blog', 'banner')) ?? (object) [];

		$blogCms->status = (int) $blogCms->status;
		$blogCms->commitment->status = (int) $blogCms->commitment->status;
		$blogCms->desktopBannerImage = getImg($blogCms->desktopBannerImage);
		$blogCms->mobileBannerImage = getImg($blogCms->mobileBannerImage);
		$blogCms->commitment->image = getImg($blogCms->commitment->image);
		$blogCms->meta = getApiMetaData('blogPage');
	    
		$page = $request->get('page', 1);
	    $limit = $request->get('limit', 9);
	    $search = $request->get('search');

	    // Base query
	    $query = BlogModel::select('blogs.*', 'blogCategory.title as categoryTitle')
	        ->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
	        ->where('blogs.isActive', 1);

	    // Apply search filter if provided
	    if (!empty($search)) {
	        $query->where(function ($query) use ($search) {
	            $query->where('blogs.title', 'like', '%' . $search . '%')
	                  ->orWhere('blogs.slug', 'like', '%' . $search . '%')
	                  ->orWhere('blogCategory.title', 'like', '%' . $search . '%');
	        });
	    }

	    // Paginate the results
    	//$blogs = $query->orderBy('id', 'desc')->paginate($limit, ['*'], 'page', $page);
    	$blogs = $query->orderBy('date', 'desc')->paginate($limit, ['*'], 'page', $page);

    	// Transform the results to include the thumbnail URL
	    $blogs->getCollection()->transform(function ($blog) {
	        $blog->thumbnail = getImg($blog->thumbnail); // Assuming getImg is a method to get the image URL
	        return $blog;
	    });

	    return response()->json([
	        'data' => $blogs->items(),
	        'pagination' => [
	            'total' => $blogs->total(),
	            'perPage' => $blogs->perPage(),
	            'currentPage' => $blogs->currentPage(),
	            'lastPage' => $blogs->lastPage(),
	            'from' => $blogs->firstItem(),
	            'to' => $blogs->lastItem(),
	        ],
	        'cms' => $blogCms,
	        'status' => 200,
	        'message' => 'Blog retrieved successfully',
	    ]);

	}

	public function detail($slug) {
		// Fetch the blog post with the given slug
	    $blog = BlogModel::select('blogs.*', 'blogCategory.title as categoryTitle')
	        ->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
	        ->where(['blogs.isActive' => 1, 'blogs.slug' => $slug])
	        ->first();

	    // Check if the blog exists
	    if (!$blog) {
	        return response()->json([
	            'message' => 'Blog not found',
	            'status' => 404,
	        ], 404);
	    }

	    $blog->meta = getApiMetaData('blog', $blog->id);
	    $category = $blog->category;

	    $latestBlogs = BlogModel::select('blogs.*', 'blogCategory.title as categoryTitle')
	        ->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
	        ->where(['blogs.isActive' => 1])
	        ->where('blogs.id', '!=', $blog->id)
	        ->latest()
	        ->take(3)
	        ->get()->map(function ($latest) {
	            return [
	            	'category' => $latest->category,
	            	'title' => $latest->title,
	            	'slug' => $latest->slug,
	            	'shortDescription' => $latest->shortDescription,
	            	'description' => $latest->description,
	            	'author' => $latest->author,
	            	'thumbnail' => getImg($latest->thumbnail),
	            	'isActive' => $latest->isActive,
	            	'categoryTitle' => $latest->categoryTitle,
	            	'created_at' => $latest->created_at,
	            	'readingTime' => calculateReadTime($latest->description),
	            ];
	        });

	    $relatedBlogs = BlogModel::select('blogs.*', 'blogCategory.title as categoryTitle')
	    ->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
	    ->where('blogs.isActive', 1)
	    ->where('blogs.category', $blog->category) // Get related blogs by category
	    ->where('blogs.id', '!=', $blog->id) // Exclude current blog
	    ->latest()
	    ->take(9)
	    ->get()->map(function ($related) {
            return [
            	'category' => $related->category,
            	'title' => $related->title,
            	'slug' => $related->slug,
            	'shortDescription' => $related->shortDescription,
            	'description' => $related->description,
            	'author' => $related->author,
            	'thumbnail' => getImg($related->thumbnail),
            	'isActive' => $related->isActive,
            	'categoryTitle' => $related->categoryTitle,
            	'created_at' => $related->created_at,
            	'readingTime' => calculateReadTime($related->description),
            ];
        });



	    // Add the thumbnail URL to the blog object
	    $blog->thumbnail = getImg($blog->thumbnail); // Assuming getImg is a method to get the image URL

	    return response()->json([
	        'data' => [
	        	'blog' => $blog,
	        	'latestBlogs' => $latestBlogs,
	        	'relatedBlogs' => $relatedBlogs,
	        ],
	        'status' => 200,
	        'message' => 'Blog retrieved successfully',
	    ]);
	}
	

}