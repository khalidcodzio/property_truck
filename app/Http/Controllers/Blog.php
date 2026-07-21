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

use App\Models\BlogModel;

class Blog extends Controller {

	public function index(Request $request) {

		$blogs = BlogModel::
		select('blogs.*', 'blogCategory.title as categoryTitle')
		->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')
		->latest('blogs.id')
		->where('blogs.isActive', 1)
		->get();

		$data = [
			'title' => 'Blogs',
			'blogs' => $blogs,
		];

		return view('frontend/blog', $data);

	}

	public function detail($slug, Request $request) {

		$blog = BlogModel::where(['blogs.isActive' => 1, 'blogs.slug' => $slug])->select('blogs.*', 'blogCategory.title as categoryTitle')
		->join('blogCategory', 'blogs.category', '=', 'blogCategory.id')->first();

		if (!$blog) {
			return redirect(route('blogPage'));
		}

		$recentBlogs = BlogModel::where(['category' => $blog->category, 'isActive' => true])->latest('id')->limit(3)->get();

		$data = [
			'title' => $blog->title,
			'blog' => $blog,
			'recentBlogs' => $recentBlogs
		];

		return view('frontend/blogDetail', $data);

	}

}