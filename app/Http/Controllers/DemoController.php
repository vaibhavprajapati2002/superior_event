<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Venue;
use App\Models\Blog;
use App\Models\Query;
use App\Models\Video;
use Illuminate\Http\Request;

class DemoController extends Controller
{
    // public function index_main()
    // {
    //     $item = Gallery::all();
    //     $services = Service::latest()->take(6)->get(); // Fetching latest six services
    //     $show = Venue::all();
    //     $value = Event::all();
    //     $open = Blog::latest()->take(2)->get(); // Fetching latest two blogs
        
    //     return view('index', compact('item', 'services', 'show', 'value', 'open'));
    // } 
    public function index_main()
{
    $item = Gallery::all();

    // Always include service with ID = 5
    $mustHaveService = Service::find(5);

    // Get latest 5 services excluding ID 5
    $otherServices = Service::where('id', '!=', 5)
                            ->latest()
                            ->take(5)
                            ->get();

    // Merge together to make 6 services
    $services = collect([$mustHaveService])->merge($otherServices);

    $show = Venue::all();
    $value = Event::all();
    $open = Blog::latest()->take(2)->get();

    return view('index', compact('item', 'services', 'show', 'value', 'open'));
}
    public function about()
    {
        return view('about');
    }

    public function blog()
    {
            $data = Blog::all();
            return view('blog', compact('data'));
    }

    public function blog_details()
    {
      
     return view ('blog-details');
    }


    public function contact()
    {
        return view('contact');
    }

    public function gallery()
    {
         $video_gallery = Video::all();  
          $image_gallery = Gallery::all();
        return view('gallery',compact('image_gallery','video_gallery'));
    
    }

    public function showgallery($id)
    {
        $events = Event::findOrFail($id);
        $images = json_decode($events->images);
        return view('showgallery',compact('events','images'));
    
    }

   public function services()
{
    $data = Service::all(); // ✅ 8 items per page
    return view('services', compact('data'));
}

public function service_details($id)
{
    $service = Service::findOrFail($id); // ✅ Fetch the selected service

    $recent_services = Service::where('id', '!=', $id)
                            ->latest()
                            ->take(5)
                            ->get();

    return view('service-details', compact('service', 'recent_services'));
}


    public function savequery(Request $request)
    {
        //dd($request->all);
        $request->validate([
            // 'name' => 'required',
            // 'email' => 'required',
            // 'phone' => 'required',
            // 'country'=> 'required',
            // 'message'=> 'required',
        ]);

        
        $query = new Query ();
        $query->name =  $request->input('name');
        $query->email = $request->input('email');
        $query->phone =  $request->input('phone');
        $query->message = $request->input('message');
        $query->country = $request->input('country');
       
        
         $query->save();

        
        return redirect()->back()->with('success', 'Query updated successfully.');
    }
    
      public function privacy_policy()
    {
        return view('privacy-policy');
    }
}
