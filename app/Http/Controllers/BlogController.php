<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Webcontrol;
use App\Models\Category;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

class BlogController extends Controller{
    
	public function index(){
	    $query = DB::table('blogs')->where('status','1')->select('*')->orderBy('id', 'desc');
		$count = $query->count();
		$blogs = $query->paginate(15);	
		$blog = Webcontrol::where('slug','blogs')->first();
		$allcate = Category::orderBy('id','desc')->get();
		return view('pages.blogs',compact('blogs', 'count', 'blog', 'allcate')); 
	}
	public function caregory_posts($slug){
	    $query = DB::table('blogs')->where(['status'=>'1', 'category'=>$slug])->select('*')->orderBy('id', 'desc');
		$count = $query->count();
		$blogs = $query->paginate(getcong('pagination_limit'));	
		$blog = Webcontrol::where('slug','blogs')->first();
		$allcate = Category::select('ctaegory.*')->join('blogs','blogs.category', '=', 'ctaegory.slug')
		->orderBy('ctaegory.id','desc')->groupBy('ctaegory.id')->get();
		return view('pages.blog-category',compact('blogs', 'count', 'blog', 'allcate')); 
	}
	
	public function single_blog($slug){
	    $pid = $slug;
	    $blog = DB::table('blogs')->where('slug', $pid)->first();
		$category = (!empty($blog->category))? $blog->category : '';
	    if(!empty($blog)){
			$blogs = DB::table('blogs')->where('category', $category)->get();
			return view('pages.single_blogs',compact('blog', 'blogs'));
		}else{
			abort('404');
		}
	}
}
