<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\teacher;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

use Illuminate\Support\Facades\Redirect;
class teachercontroller extends Controller
{
    public function index(){
        $tenant_id=Auth::user()->tenant_id;
        $teachers=teacher::where('tenant_id',$tenant_id)->get();
        return Inertia::render('Teachers/Index', ['tenant_id'=>$tenant_id,'teachers'=>$teachers]);

    }
    public function create(Request $r){
        $valdiate=$r->validate([
            'full_name'=>'required|string|max:255',
            'subject'=>'required|string|max:255',
        ]);
        $valdiate['tenant_id']=Auth::user()->tenant_id;
        teacher::create($valdiate);
        return Redirect::route('teachers.index');

        
    }
    public function update(Request $r, $id){
        $valdiate=$r->validate([
            'full_name'=>'required|string|max:255',
            'subject'=>'required|string|max:255',
            
        ]);
        $teachers=teacher::findOrFail($id);
        $teachers->update($valdiate);
        return Redirect::route('teachers.index');
    }
    public function delete($id){
        $teachers=teacher::where('tenant_id',Auth::user()->tenant_id)->findorfail($id);
        $teachers->delete();
        return Redirect::route('teachers.index');
    }
}
