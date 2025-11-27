<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Query;
use App\Models\Service;
use App\Models\Venue;
use App\Models\Video;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables as Datatables;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.home');
    }
    public function manage_events(Request $request)
    {
        $data = Event::all();
        $services=Service::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                $images = json_decode($row->images);
                $imageHTML = '';
                foreach ($images as $image) {
                    $imageHTML .= '<img src="' . asset("EventsImages/" . $image) . '" width="80">';
                }
                return $imageHTML;
            } )
            ->addColumn('action', function($row){
                $btn = ' <a data-bs-toggle="modal" href="#editModal' . $row->id . '">✏️</a>';
                $btn = $btn . '<a href="javascript:void(0);" id="' . $row->id . '" class="delete btn ml-3 btn">🗑️</a>';
                return $btn;
            })
            ->rawColumns(['action','image'])
            ->make(true);
        }
        return view('admin.manage-events', compact('data','services'));
    }

    public function saveevent(Request $request)
{
   dd($request->all());
    // Validate the incoming request data
    $validatedData = $request->validate([
        'title' => 'required',
        'images.*' => 'required', // Validate each image
        'description' => 'required',
        // 'location' => 'required',
    ]);

    // Initialize an array to store the paths of uploaded images
    $imagePaths = [];
    
    // Process each uploaded image
    $count = 1;
    foreach ($request->file('images') as $image) {
        if ($image->isValid()) {
            // Generate a unique filename for each image
            $filename = time() . '_'. $count . $image->getClientOriginalName();
            // Move the image to the desired location
            $image->move('EventsImages/', $filename);
            // Add the image path to the array
            $imagePaths[] = $filename;
            $count ++;
        }
    }

   
    $jsonImages = json_encode($imagePaths);


    $event = new Event();
     $event->title = $request->input('title');
    $event->description = $request->input('description');
    $event->location = $request->input('location');
    if($request->type){
        $event->type = 'featured';
    }
    $event->service_id = 1;
    $event->images = $jsonImages; // Store JSON string of image paths

    
    $event->save();

    return redirect()->back()->with('success', 'Event created successfully.');
}

    public function update_event(Request $request ,$id)
    {
    // Validate the incoming request data
    $validatedData = $request->validate([
        'title' => 'required',
        'description' => 'required',
        'location'=>'required',

    ]);
       

    // Initialize an array to store the paths of uploaded images
    $imagePaths = [];
    // Process each uploaded image
    $count = 1;
    if($request->images){
        foreach ($request->file('images') as $image) {
            if ($image->isValid()) {
                // Generate a unique filename for each image
                $filename = time() . '_'. $count . $image->getClientOriginalName();
                // Move the image to the desired location
                $image->move('EventsImages/', $filename);
                // Add the image path to the array
                $imagePaths[] = $filename;
                $count ++;
            }
        }
        
        $jsonImages = json_encode($imagePaths);
    }


    $event = Event::find($id);
     $event->title = $request->input('title');
    $event->description = $request->input('description');
    $event->location = $request->input('location');
    if($request->type){
        $event->type = 'featured';
    }
    $event->service_id = 1;
    if($request->images){
        $event->images = $jsonImages; // Store JSON string of image paths
    }

    
    $event->save();

    return redirect()->back()->with('success', 'Event created successfully.');  

    }

    public function delete_event(Request $request)
    {
        $event = Event::find($request->id);
        $event->delete();
        return response()->json(['success', true]);
    }



    public function manage_venues(Request $request)
    {
        $data = Venue::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                $image = '<img src="' . asset("VenueImages/" . $row->image) . '" width="80">';
                return $image;
            } )
            ->addColumn('action', function($row){
                $btn = ' <a data-bs-toggle="modal" href="#editModal' . $row->id . '">✏️</a>';
                $btn = $btn . '<a href="javascript:void(0);" id="' . $row->id . '" class="delete btn ml-3 btn">🗑️</a>';
                return $btn;
            })
            ->rawColumns(['action', 'image'])
            ->make(true);
        }
        return view('admin.manage-venues', compact('data'));
    }

    public function save_venue(Request $request)
    {
        //dd($request->all());
              // Validate the incoming request data
            //   $request->validate([
            //     'name' => 'required',
            //     'star' => 'nullable',
            //     'type' => 'required',
            //     'seats' => 'required',
            //     'starting_price' => 'required',
            //     'image' => 'required',
            // ]);
            
            // Create a new venue instance and fill it with the validated data
            $venue = new Venue();
            $venue->name =  $request->input('name');
            $venue->type =  $request->input('type');
            $venue->seats = $request->input('seats');
            $venue->starting_price = $request->input('starting_price');

            if ($request->hasFile('image')) {
                $file1 = $request->file('image');
                $ext1 = $file1->getClientOriginalExtension();
                $filename1 = time() . '.' . $ext1;
                $file1->move('VenueImages/', $filename1);
                $venue->image = $filename1;
             
              }
           
            $venue->save();
    
           
            return redirect()->back()->with('success', 'venue created successfully.');
    
    }

    public function update_venue(Request $request ,$id)
    {
        //dd($request->all());
              // Validate the incoming request data
            //   $request->validate([
            //     'name' => 'required',
            //     'star' => 'nullable',
            //     'type' => 'required',
            //     'seats' => 'required',
            //     'starting_price' => 'required',
            //     'image' => 'required',
            // ]);
            
            // Create a new venue instance and fill it with the validated data
            $venue = Venue::find($id);
            $venue->name =  $request->input('name');
            $venue->type =  $request->input('type');
            $venue->seats = $request->input('seats');
            $venue->starting_price = $request->input('starting_price');

            if ($request->hasFile('image')) {
                $file1 = $request->file('image');
                $ext1 = $file1->getClientOriginalExtension();
                $filename1 = time() . '.' . $ext1;
                $file1->move('VenueImages/', $filename1);
                $venue->image = $filename1;
             
              }
           
            $venue->save();
    
           
            return redirect()->back()->with('success', 'venue updated successfully.');
    }

    public function delete_venue(Request $request)
    {
        $venue = Venue::find($request->id);
        $venue->delete();
        return response()->json(['success', true]);
    }



    public function manage_services(Request $request)
    {
        $data = Service::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image1', function($row){
                $image = '<img src="' . asset("ServiceImages/" . $row->image1) . '" width="80">';
                return $image;
            } )
            ->addColumn('image2', function($row){
                $image = '<img src="' . asset("ServicesImages/" . $row->image2) . '" width="80">';
                return $image;
            } )
            ->addColumn('action', function($row){
                $btn = ' <a data-bs-toggle="modal" href="#editModal' . $row->id . '">✏️</a>';
                $btn = $btn . '<a href="javascript:void(0);" id="' . $row->id . '" class="delete btn ml-3 btn">🗑️</a>';
                return $btn;
            })
            ->rawColumns(['action', 'image1', 'image2'])
            ->make(true);
        }
        return view('admin.manage-services', compact('data'));
    }

    public function save_service(Request $request)
    {
        //dd($request->all());
        // $request->validate([
        //     'name' => 'required|string',
        //     'starting_rate' => 'required|string',
        //     'description' => 'required|string',
        //     'key_tags' => 'required|array',
        //     'image1' => 'required|string',
        //     'image2' => 'required|string',
        // ]);

        // Create a new service instance and fill it with the validated data
        $service = new Service();
        $service->name = $request->input('name');
        $service->starting_price = $request->input('starting_price');
        $service->description =  $request->input('description');
        // $key_tags = explode(',', $request->key_tags);
        // $service->tags = json_encode($key_tags, true);
        $keyTagsJson = json_encode($request->key_tags);
        $service->key_tags = $keyTagsJson; // Assign the JSON-encoded tags
        if ($request->hasFile('image1')) {
            $file1 = $request->file('image1');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('ServiceImages/', $filename1);
            $service->image1 = $filename1;
         
          }
          if ($request->hasFile('image2')) {
            $file1 = $request->file('image2');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('ServicesImages/', $filename1);
            $service->image2 = $filename1;
            $service->save();
          }

        
        return redirect()->back()->with('success', 'service created successfully.');

    }

    public function update_service(Request $request ,$id)
    {
        // $request->validate([
        //     'name' => 'required|string',
        //     'starting_rate' => 'required|string',
        //     'description' => 'required|string',
        //     'key_tags' => 'required|array',
        //     'image1' => 'required|string',
        //     'image2' => 'required|string',
        // ]);

        // Create a new service instance and fill it with the validated data
        $service = Service::find($id);
        $service->name = $request->input('name');
        $service->starting_price = $request->input('starting_price');
        $service->description =  $request->input('description');
        $keyTagsJson = json_encode($request->key_tags);
        $service->key_tags = $keyTagsJson;
        // Assign the JSON-encoded tags
        // $keyTagsJson = json_encode($request->key_tags);
        // $service->key_tags = $keyTagsJson; // Assign the JSON-encoded tags
        if ($request->hasFile('image1')) {
            $file1 = $request->file('image1');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('ServiceImages/', $filename1);
            $service->image1 = $filename1;
         
          }
          if ($request->hasFile('image2')) {
            $file1 = $request->file('image2');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('ServicesImages/', $filename1);
            $service->image2 = $filename1;
            $service->save();
          }

        // Save the service to the database
        $service->save();

        // Redirect the user back to the index page with a success message
        return redirect()->back()->with('success', 'service updated successfully.');

    }

    public function delete_service(Request $request)
    {
        $service = Service::find($request->id);
        $service->delete();
        return response()->json(['success', true]);
    }

    public function manage_gallery(Request $request)
    {
        $data = Gallery::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                $image = '<img src="' . asset("GalleryImages/" . $row->image) . '" width="80">';
                return $image;
            } )
            ->addColumn('action', function($row){
                $btn = ' <a data-bs-toggle="modal" href="#editModal' . $row->id . '">✏️</a>';
                $btn = $btn . '<a href="javascript:void(0);" id="' . $row->id . '" class="delete btn ml-3 btn">🗑️</a>';
                return $btn;
            })
            ->rawColumns(['action', 'image'])
            ->make(true);
        }
        return view('admin.manage-gallery', compact('data'));
    }


    public function save_gallery(Request $request)
    {
       // dd($request->all());// Validate the incoming request data
        // $request->validate([
        //     'image' => 'required',
        //     'event' => 'required',
        //     'type' => 'required',
        // ]);

        // Create a new gallery instance and fill it with the validated data
        $gallery = new Gallery();
        $gallery->event =  $request->input('event');
        $gallery->type = $request->input('type');
        if ($request->hasFile('image')) {
            $file1 = $request->file('image');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('GalleryImages/', $filename1);
            $gallery->image = $filename1;
         
          }
        
         $gallery->save();

        
        return redirect()->back()->with('success', 'gallery created successfully.');

    }

    public function update_gallery(Request $request , $id)
    {
        $gallery = Gallery::find($id);
        if($request->event){
            $gallery->event =  $request->input('event');
        }
        if($request->type){
            $gallery->type = $request->input('type');
        }
        if ($request->hasFile('image')) {
            $file1 = $request->file('image');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('GalleryImages/', $filename1);
            $gallery->image = $filename1;
         
          }
        
         $gallery->save();

        
        return redirect()->back()->with('success', 'gallery updated successfully.');
    }

    public function delete_gallery(Request $request)
    {
        $gallery = Gallery::find($request->id);
        $gallery->delete();
        return response()->json(['success', true]);
    } 

    public function manage_blogs(Request $request)
    {
        $data = Blog::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                $image = '<img src="' . asset("BlogImages/" . $row->image) . '" width="80">';
                return $image;
            } )
            ->addColumn('action', function($row){
                $btn = ' <a data-bs-toggle="modal" href="#editModal' . $row->id . '">✏️</a>';
                $btn = $btn . '<a href="javascript:void(0);" id="' . $row->id . '" class="delete btn ml-3 btn">🗑️</a>';
                return $btn;
            })
            ->rawColumns(['action', 'image'])
            ->make(true);
        }
        return view('admin.manage-blogs',compact('data'));
    }

    public function save_blog(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'image' => 'required',
            'tags'=> 'required',
        ]);

        
        $blog = new Blog ();
        $blog->title =  $request->input('title');
         $blog->short_description =  $request->input('short_description');
        $blog->description = $request->input('description');
        $tags = explode(',', $request->tags);
        $blog->tags = json_encode($tags, true);
        if ($request->hasFile('image')) {
            $file1 = $request->file('image');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('BlogImages/', $filename1);
            $blog->image = $filename1;
         
          }
        
         $blog->save();

        
        return redirect()->back()->with('success', 'blog updated successfully.');
    }


    public function update_blog(Request $request ,$id)
    {
        $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'image' => 'required',
            'tags'=> 'required',
        ]);

        
        $blog = Blog::find($id);
        $blog->title =  $request->input('title');
          $blog->short_description =  $request->input('short_description');
        $blog->description = $request->input('description');
        $tags = explode(',', $request->tags);
        $blog->tags = json_encode($tags, true);
        if ($request->hasFile('image')) {
            $file1 = $request->file('image');
            $ext1 = $file1->getClientOriginalExtension();
            $filename1 = time() . '.' . $ext1;
            $file1->move('BlogImages/', $filename1);
            $blog->image = $filename1;
         
          }
        
         $blog->save();

        
        return redirect()->back()->with('success', 'blog updated successfully.');
    }

    public function delete_blog(Request $request)
    {
        $blog = Blog::find($request->id);
        $blog->delete();
        return response()->json(['success', true]);
    } 


    public function manage_query(Request $request)
    {
        $data = Query::all();
        if($request->ajax()){
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = ' &nbsp;&nbsp;<a href="javascript:void(0);" id="' . $row->id . '" class="delete">🗑️</a>';
                $btn = $btn . '<a href="mailto:aishrashasoni84063@gmail.com" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#' . $row->id . '">Resolve Query</a>';
                return $btn;
            })
            ->rawColumns(['action', 'image'])
            ->make(true);
        }
        return view('admin.manage-query', compact('data'));
    }


    

    public function delete_query(Request $request)
    {
        $query = Query::find($request->id);
        $query->delete();
        return response()->json(['success', true]);
    } 

      public function manage_video(Request $request)
{
    $data = Video::all();

    if ($request->ajax()) {

        return Datatables::of($data)
            ->addColumn('iframe', function($row){
                return $row->iframe;   // Raw iframe output
            })
            ->addColumn('action', function($row){
                return '
                    <a data-bs-toggle="modal" href="#editModal'.$row->id.'">✏️</a>
                    <a href="javascript:void(0);" id="'.$row->id.'" class="delete btn ml-3 btn">🗑️</a>
                ';
            })
            ->rawColumns(['iframe','action'])
            ->make(true);
    }

    return view('admin.manage-video', compact('data'));
}


    public function save_video(Request $request)
    {
       
        // Create a new service instance and fill it with the validated data
        $video = new Video();
        $video->name = $request->input('name');
        $video->iframe =  $request->input('iframe');

        $video->save();
        
        return redirect()->back()->with('success', 'Video created successfully.');

    }

    public function update_video(Request $request ,$id)
    {
        // $request->validate([
        //     'name' => 'required|string',
        //     'starting_rate' => 'required|string',
        //     'description' => 'required|string',
        //     'key_tags' => 'required|array',
        //     'image1' => 'required|string',
        //     'image2' => 'required|string',
        // ]);

        // Create a new service instance and fill it with the validated data
        $video = Video::find($id);
        $video->name = $request->input('name');
        $video->iframe =  $request->input('iframe');
        $video->save();

        // Redirect the user back to the index page with a success message
        return redirect()->back()->with('success', 'video updated successfully.');

    }

    public function delete_video(Request $request)
    {
        $video = Video::find($request->id);
        $video->delete();
        return response()->json(['success', true]);
    }

    
}
