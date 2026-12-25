<?php
namespace App\Http\Controllers;
use App\Models\Turtle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
class TurtleController extends Controller {
 public function index() { $turtles=Turtle::with('user')->latest()->get(); return view('welcome',compact('turtles')); }
 public function users() { $users=User::withCount('turtles')->orderBy('name')->get(); return view('users.index',compact('users')); }
 public function userTurtles(User $user) { $turtles=$user->turtles()->with('user')->get(); return view('users.turtles',compact('user','turtles')); }
 public function create() { return view('turtles.create'); }
 public function store(Request $request) {
  $validated=$this->validateTurtle($request);
  if($request->hasFile('image')) { $file=$request->file('image'); $image=Image::decode($file)->scaleDown(width:800); $path='turtles/'.uniqid().'.'.$file->getClientOriginalExtension(); Storage::disk('public')->put($path,$image->encode()); $validated['image_path']=$path; }
  $request->user()->turtles()->create($validated);
  return redirect()->route('turtles.index')->with('success','Черепаха успешно добавлена!');
 }
 public function show(Turtle $turtle) { return view('turtles.show',compact('turtle')); }
 public function edit(Turtle $turtle) { abort_unless(auth()->user()->can('update',$turtle),403); return view('turtles.edit',compact('turtle')); }
 public function update(Request $request,Turtle $turtle) {
  abort_unless($request->user()->can('update',$turtle),403); $validated=$this->validateTurtle($request);
  if($request->hasFile('image')) { if($turtle->image_path) Storage::disk('public')->delete($turtle->image_path); $file=$request->file('image'); $image=Image::decode($file)->scaleDown(width:800); $path='turtles/'.uniqid().'.'.$file->getClientOriginalExtension(); Storage::disk('public')->put($path,$image->encode()); $validated['image_path']=$path; }
  unset($validated['user_id']); $turtle->update($validated); return redirect()->route('turtles.index')->with('success','Черепаха обновлена!');
 }
 public function destroy(Turtle $turtle) { abort_unless(auth()->user()->can('delete',$turtle),403); $turtle->delete(); return back()->with('success','Черепаха перемещена в удалённые!'); }
 public function trashed() { abort_unless(auth()->user()->is_admin,403); $turtles=Turtle::onlyTrashed()->with('user')->get(); return view('turtles.trashed',compact('turtles')); }
 public function restore($id) { abort_unless(auth()->user()->is_admin,403); Turtle::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success','Запись восстановлена!'); }
 public function forceDelete($id) { abort_unless(auth()->user()->is_admin,403); Turtle::onlyTrashed()->findOrFail($id)->forceDelete(); return back()->with('success','Запись удалена навсегда!'); }
 private function validateTurtle(Request $request): array { return $request->validate(['name'=>'required|string|max:255','latin_name'=>'required|string|max:255','description'=>'required|string','details'=>'nullable|string','image'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:10240','discovered_at'=>'nullable|date']); }
}
