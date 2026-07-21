<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\PageModel;
use App\Models\SolutionModel;
use App\Models\SolutionCategoryModel;
use App\Models\SolutionSubCategoryModel;
use App\Models\AdvantageModel;
use App\Models\ProjectModel;
use App\Models\TestimonialModel;
use App\Models\ClientModel;

class Page extends Controller {	

	public function index($slug) {

		//check the page first
		$result = PageModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if ($result) {
			$result->meta = getApiMetaData('page', $result->id);
			
			return response()->json([
		        'data' => $result,
		        'status' => 200,
		        'template' => 'page',
		        'message' => 'Data retrieved successfully',
		    ]);
		}

		$result = SolutionCategoryModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if ($result) {
			$result = $this->category($result);

			return response()->json([
		        'data' => $result,
		        'status' => 200,
		        'template' => 'category',
		        'message' => 'Data retrieved successfully',
		    ]);
		}

		$result = SolutionSubCategoryModel::select('solution_subcategory.*', 'solution_category.title as categoryTitle')->join('solution_category', 'solution_subcategory.category_id', '=', 'solution_category.id')->where(['solution_subcategory.isActive' => 1, 'solution_subcategory.slug' => $slug])->first();

		if ($result) {
			$result = $this->subcategory($result);

			return response()->json([
		        'data' => $result,
		        'status' => 200,
		        'template' => 'subcategory',
		        'message' => 'Data retrieved successfully',
		    ]);
		}

		if (!$result) {
			return response()->json([
	            'message' => 'Data not found',
	            'status' => 404,
	        ], 404);
		}
	}	

	public function category($category) {

		$category->products = SolutionModel::where(['isActive' => 1, 'category' => $category->id])
        ->latest()
        ->get()
        ->map(function ($solution) {
            return [
                'title' => $solution->title,
                'slug' => $solution->slug,
                'shortDescription' => $solution->shortDescription,
                'description' => $solution->description,
                'thumbnail' => getImg($solution->thumbnail),
            ];
        });

		$category->subcategories = SolutionSubCategoryModel::where(['isActive' => 1, 'category_id' => $category->id])
        ->latest()
        ->get()
        ->map(function ($subCat) {
            return [
                'title' => $subCat->title,
                'slug' => $subCat->slug,
                'shortDescription' => $subCat->shortDescription,
                'description' => $subCat->description,
                'thumbnail' => getImg($subCat->thumbnailImage),
                'banner' => getImg($subCat->bannerImage),
            ];
        });

		$category->thumbnail = getImg($category->thumbnail);
		$category->bannerImage = getImg($category->bannerImage);

		// Decode JSON fields
	    $category->promise = json_decode($category->promise);
	    $category->advantage = json_decode($category->advantage);
	    $category->projects = json_decode($category->projects);
	    $category->testimonials = json_decode($category->testimonials);
	    $category->clients = json_decode($category->clients);

		// Process advantages if they exist
	    if (!empty($category->advantage->advantages)) {
	        $advantageIds = $category->advantage->advantages;

	        $category->advantage->advantages = AdvantageModel::where('isActive', true)
	            ->whereIn('id', $advantageIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $advantageIds) . ")")
	            ->get()
	            ->map(function ($advantage) {
	                return [
	                    'title' => $advantage->title,
	                    'description' => $advantage->description,
	                    'image' => getImg($advantage->image),
	                ];
	            });
	    }

	    // Process projects if they exist
	    if (!empty($category->projects->projects)) {
	        $projectIds = $category->projects->projects;

	        $category->projects->projects = ProjectModel::where('isActive', true)
	            ->whereIn('id', $projectIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $projectIds) . ")")
	            ->get()
	            ->map(function ($project) {
	                return [
	                    'title' => $project->title,
	                    'image' => getImg($project->projectImage),
	                ];
	            });
	    }

	    // // Process testimonials if they exist
	    // if (!empty($category->testimonials->testimonials)) {
	    //     $testimonialIds = $category->testimonials->testimonials;

	    //     $category->testimonials->testimonials = TestimonialModel::where('isActive', true)
	    //         ->whereIn('id', $testimonialIds)
	    //         ->get()
	    //         ->map(function ($testimonial) {
	    //             return [
	    //                 'type' => $testimonial->type,
	    //                 'name' => $testimonial->name,
	    //                 'designation' => $testimonial->designation,
	    //                 'video' => $testimonial->iframe,
	    //                 'image' => getImg($testimonial->image),
	    //             ];
	    //         });
	    // }

	    if (!empty($category->testimonials->testimonials)) {
		    $testimonialIds = $category->testimonials->testimonials;

		    $category->testimonials->testimonials = TestimonialModel::where('isActive', true)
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

	    // Process clients if they exist
	    if (!empty($category->clients->clients)) {
	        $clientIds = $category->clients->clients;

	        $category->clients->clients = ClientModel::where('isActive', true)
	            ->whereIn('id', $clientIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $clientIds) . ")")
	            ->get()
	            ->map(function ($client) {
	                return [
	                    'title' => $client->title,
	                    'image' => getImg($client->thumbnail),
	                ];
	            });
	    }

	    $category->meta = getApiMetaData('solutionCategory', $category->id);

		return $category;
	}

	public function subcategory($subcategory) {

		$subcategory->thumbnailImage = getImg($subcategory->thumbnailImage);
		$subcategory->bannerImage = getImg($subcategory->bannerImage);

		$subcategory->products = SolutionModel::where(['isActive' => 1, 'category' => $subcategory->category_id, 'subcategory' => $subcategory->id])
        ->latest()
        ->get()
        ->map(function ($solution) {
            return [
                'title' => $solution->title,
                'slug' => $solution->slug,
                'shortDescription' => $solution->shortDescription,
                'description' => $solution->description,
                'thumbnail' => getImg($solution->thumbnail),
            ];
        });

        $subcategory->meta = getApiMetaData('solutionSubCategory', $subcategory->id);

        return $subcategory;

	}

}