<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Album;
use App\Albums_image;
use \Carbon\Carbon;
use Image;
class AlbumsController extends Controller
{

// Website views load==========================
  public function allimages (){
    $pictures = Albums_image::orderBy('created_at', 'desc')->get();
    $albums = Album::orderBy('created_at', 'desc')->get();
    return view ('website.gallery.index', compact ('pictures'), compact ('albums'));
  }
  public function galleryimages ($album_id) {
      $album=Album::find($album_id);
      return view('website.gallery.albumimages', compact('album'));
  }
// CMS part starts here========================
  public function index ($id){
    // $albums = Album::orderBy('created_at', 'desc')->get();
    if(\Auth::check()){
        if(\Auth::user()->role=='manager'){
            $restaurant_id=\Auth::user()->locations->first()->id;
        }
        elseif(\Auth::user()->role=='user'){
            return redirect('/');
        }
        else{
            $restaurant_id=$id;
        }
        //dd($restaurant_id);
  //Main code start
      $albumpics=Album::where('restaurant_id', '=', $restaurant_id)->get();
        return view('manager/albumupload', compact('albumpics'));
  // Main code end
    }
    else{
        return redirect("/login");
    }
  }
  public function uploadalbum($id, Request $request){
    // $albums = Album::orderBy('created_at', 'desc')->get();
    if(\Auth::check()){
        if(\Auth::user()->role=='manager'){
            $restaurant_id=\Auth::user()->locations->first()->id;
        }
        elseif(\Auth::user()->role=='user'){
            return redirect('/');
        }
        else{
            $restaurant_id=$id;
        }
        //main code start
        foreach ($request->file as $file) {
          $name=$file->getClientOriginalName();
          $restid=request('restid');
          $now=Carbon::now()->timestamp;
          $filename=$now.'_'.$name;
          $thumb_filewithpath='images/album-thumbnails/'.$filename;
          $large_filewithpath='images/album-photos/'.$filename;
          $this->validate($request, [
            // 'file' => 'image|mimes:jpeg,jpg,png|max:1000',
          ]);
          $uploadsuccess=Image::make($file)->fit(1366,430)->save($large_filewithpath);
          Image::make($file)->fit(240,240)->save($thumb_filewithpath);
          Album::create([
            'image_name'=>$filename,
            'restaurant_id'=>$restid,
          ]);
        }
        return \Redirect::back();
        // Main code end
    }
    else{
        return redirect("/login");
    }
  }
  // public function create (){
  //   return view ('website.cms.album.new');
  // }
  //
  //
  // public function store (Request $request){
  //
  //     $this->validate($request, [
  //       'album_name'=>'required',
  //     ]);
  //
  //     $albuminsert=Album::create([
  //       'name'=>$request->album_name,
  //     ]);
  //
  //     \Session::flash('flash_message','New album has been created');
  //     return redirect ('/cms/album/'.$albuminsert->id.'/edit');
  // }
  //
  // public function edit ($id) {
  //     $album=Album::find($id);
  //     return view('website.cms.album.edit', compact('album'));
  // }
  //
  // public function update (Request $request, $id){
  //
  //     $this->validate($request, [
  //       'album_name'=>'required',
  //     ]);
  //
  //   Album::where('id', '=', $id)
  //             ->update([
  //               'name'=>$request->album_name,
  //             ]);
  //
  //     \Session::flash('flash_message','The album name has been updated');
  //     return redirect ('/cms/album/'.$id.'/edit');
  //
  // }

// Upload method starts here=================================
// public function upload_pics(Request $request){
//
//       foreach ($request->file as $file) {
//
//         $name=$file->getClientOriginalName();
//
//         $now=Carbon::now()->timestamp;
//
//         $filename=$now.'_'.$name;
//
//         $thumb_filewithpath='storage/upload/gallery/thumb/'.$filename;
//         $large_filewithpath='storage/upload/gallery/large/'.$filename;
//
//         $this->validate($request, [
//           // 'file' => 'image|mimes:jpeg,jpg,png|max:1000',
//         ]);
//
//         $uploadsuccess=Image::make($file)->resize(800, null, function ($constraint) {
//           $constraint->aspectRatio();
//         })->save($large_filewithpath);
//
//         Image::make($file)->fit(240,240)->save($thumb_filewithpath);
//
//         Albums_image::create([
//           'album_id'=>$request->album_id,
//           'image_file'=>$filename,
//         ]);
//
//       }
//
//
// 	}
// Upload method ends here===================================
// public function deletealbum(Request $request)
// {
//   $albumid=$request->albumid;
//   Album::find($albumid)->albumimages()->delete();
//   Album::find($albumid)->delete();
// }
public function deleteimage($id)
{
  if(\Auth::check()){
      if(\Auth::user()->role=='manager'){
          $restaurant_id=\Auth::user()->locations->first()->id;
      }
      elseif(\Auth::user()->role=='user'){
          return redirect('/');
      }
      else{
          $restaurant_id=$id;
      }
      //main code start
      $deleteid=request('deleteid');
      $filename=Album::where('id', '=', $deleteid)->value('image_name');
      Album::find($deleteid)->delete();
      $thumb_filewithpath='images/album-thumbnails/'.$filename;
      $large_filewithpath='images/album-photos/'.$filename;
      unlink($thumb_filewithpath);
      unlink($large_filewithpath);
      return \Redirect::back();
      // Main code end
  }
  else{
      return redirect("/login");
  }
}


}//main function end
