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
use App\Models\PageModel;

use App\Models\ProductFeatureModel;
use App\Models\ProductBenefitModel;
use App\Models\ProductCertificationModel;
use App\Models\ProductFaqModel;
use App\Models\ProductVideoModel;

class Solution extends Controller {	

	public function category($slug) {

		//Check Product
		$product = SolutionModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if (!empty($product)) {
			return $this->product($slug);
		}

		//Check Category
		$category = SolutionCategoryModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if (!empty($category)) {
			return $this->getCategoryData($slug);
		}

		//Check Page
		$pageResult = PageModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if (!empty($pageResult)) {

			$pageResult->meta = getApiMetaData('page', $pageResult->id);
			
			return response()->json([
		        'data' => $pageResult,
		        'status' => 200,
		        'template' => 'page',
		        'message' => 'Data retrieved successfully',
		    ], 200);

		}

		return response()->json([
	        'data' => [],
	        'status' => 404,
	        'template' => 'category',
	        'message' => 'Data retrieved successfully',
	    ], 404);


	}

	public function getCategoryData($slug) {
		
		$category = SolutionCategoryModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if (!$category) {
			return response()->json([
	            'message' => 'Solution not found',
	            'template' => 'category',
	            'status' => 404,
	        ], 404);
		}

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

		// Return the response
	    return response()->json([
	        'data' => $category,
	        'status' => 200,
	        'template' => 'category',
	        'message' => 'Solution category retrieved successfully',
	    ]);
	}

	public function category_10052025($slug) {
		
		$category = SolutionCategoryModel::where(['isActive' => 1, 'slug' => $slug])->first();

		if (!$category) {

			//check for the page

			$pageResult = PageModel::where(['isActive' => 1, 'slug' => $slug])->first();

			if ($pageResult) {
				$pageResult->meta = getApiMetaData('page', $pageResult->id);
				
				return response()->json([
			        'data' => $pageResult,
			        'status' => 200,
			        'template' => 'page',
			        'message' => 'Data retrieved successfully',
			    ]);
			}

			return response()->json([
	            'message' => 'Solution not found',
	            'template' => 'category',
	            'status' => 404,
	        ], 404);
		}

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

		// Return the response
	    return response()->json([
	        'data' => $category,
	        'status' => 200,
	        'template' => 'category',
	        'message' => 'Solution category retrieved successfully',
	    ]);
	}

	public function subcategory($slug) {
		
		$subcategory = SolutionSubCategoryModel::select('solution_subcategory.*', 'solution_category.title as categoryTitle')->join('solution_category', 'solution_subcategory.category_id', '=', 'solution_category.id')->where(['solution_subcategory.isActive' => 1, 'solution_subcategory.slug' => $slug])->first();

		if (!$subcategory) {
			return response()->json([
	            'message' => 'Solution subcategory not found',
	            'status' => 404,
	        ], 404);
		}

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

        // Return the response
	    return response()->json([
	        'data' => $subcategory,
	        'status' => 200,
	        'template' => 'subcategory',
	        'message' => 'Solution subcategory retrieved successfully',
	    ]);

	}

	public function product($slug) {
		
		$product = SolutionModel::from('solutions as a')
	    ->select('a.*', 'b.title as categoryTitle', 'c.title as subcategoryTitle')
	    ->join('solution_category as b', 'a.category', '=', 'b.id')
	    ->leftJoin('solution_subcategory as c', 'a.subcategory', '=', 'c.id')
	    ->where([
	        'a.isActive' => 1,
	        'a.slug' => $slug,
	    ])
	    ->first();

		if (!$product) {
			return response()->json([
	            'message' => 'Product not found',
	            'template' => 'product',
	            'status' => 404,
	        ], 404);
		}

		$product = collect([$product])->map(function ($item) {
		    $item->thumbnail = getImg($item->thumbnail);

		    $images = [];
		    foreach (['image1', 'image2', 'image3', 'image4'] as $key) {
		        if (!empty($item->$key)) {
		            $images[] = getImg($item->$key);
		        }
		    }
		    $item->images = $images;

		    return $item;
		})->first();

		// Decode JSON fields
	    $product->features = json_decode($product->features);
	    $product->benefits = json_decode($product->benefits);
	    $product->certifications = json_decode($product->certifications);
	    $product->faqs = json_decode($product->faqs);
	    $product->videos = json_decode($product->videos);

		// Process features if they exist
	    if (!empty($product->features->features)) {
	        $featuresIds = $product->features->features;

	        $product->features->features = ProductFeatureModel::where('isActive', true)
	            ->whereIn('id', $featuresIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $featuresIds) . ")")
	            ->get()
	            ->map(function ($feature) {
	                return [
	                    'title' => $feature->title,
	                    'image' => getImg($feature->thumbnail),
	                ];
	            });
	    }

	    // Process projects if they exist
	    if (!empty($product->benefits->benefits)) {
	        $benefitIds = $product->benefits->benefits;

	        $product->benefits->benefits = ProductBenefitModel::where('isActive', true)
	            ->whereIn('id', $benefitIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $benefitIds) . ")")
	            ->get()
	            ->map(function ($project) {
	                return [
	                    'title' => $project->title,
	                    'image' => getImg($project->thumbnail),
	                ];
	            });
	    }

	    if (!empty($product->certifications->certifications)) {
		    $certificationIds = $product->certifications->certifications;

		    $product->certifications->certifications = ProductCertificationModel::where('isActive', true)
		        ->whereIn('id', $certificationIds)
		        ->orderByRaw("FIELD(id, " . implode(',', $certificationIds) . ")")
		        ->get()
		        ->map(function ($certification) {
		            return [
		                'title' => $certification->title,
		                'image' => getImg($certification->thumbnail),
		            ];
		        });
		}

	    // Process faq if they exist
	    if (!empty($product->faqs->faqs)) {
	        $faqIds = $product->faqs->faqs;

	        $product->faqs->faqs = ProductFaqModel::where('isActive', true)
	            ->whereIn('id', $faqIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $faqIds) . ")")
	            ->get()
	            ->map(function ($faq) {
	                return [
	                    'title' => $faq->title,
	                    'description' => $faq->description,
	                ];
	            });
	    }

	    if (!empty($product->videos->videos)) {
	        $videoIds = $product->videos->videos;

	        $product->videos->videos = ProductVideoModel::where('isActive', true)
	            ->whereIn('id', $videoIds)
	            ->orderByRaw("FIELD(id, " . implode(',', $videoIds) . ")")
	            ->get()
	            ->map(function ($video) {
	                return [
	                    'title' => $video->title,
	                    'video' => $video->video,
	                ];
	            });
	    }

	    $product->meta = getApiMetaData('solution', $product->id);

		// Return the response
	    return response()->json([
	        'data' => $product,
	        'status' => 200,
	        'template' => 'product',
	        'message' => 'Product retrieved successfully',
	    ]);
	}
	

}