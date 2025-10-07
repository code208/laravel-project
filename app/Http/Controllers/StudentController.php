<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //
    function add(Request $request){
        $student= new Student();
        $student->name=$request->name;     
        $student->email=$request->email;
        $student->phone=$request->phone;
      $student->save();
      if($student){
          return redirect('list');
      }
      else{
        return "not added";
      }  
    }
    function list(){
     $studentData= Student::paginate(5);
    return view('list-student', ['students'=>$studentData]);
    }

    function delete($id){
     $isDeleted=Student::destroy($id);
        if($isDeleted){
         return redirect('list');
        }
        else{
            return "data has not been deleted";
        }

    }

    function edit($id){
        $student= Student::find($id);
    return view('edit-student', ['data'=>$student]);

    }
    function editStudent(Request $request, $id){
         $student= Student::find($id);
           $student->name=$request->name;
        $student->email=$request->email;
        $student->phone=$request->phone;
        if ($student->save()) {
            return redirect('list');
        }
        else{
            return "data has not been updated";
        }
    }
  function view($id){
        $student = Student::find($id);
        return view('view-student', ['student' => $student]);
    }
    
   function search(Request $request){
$studentData = Student::where('name', 'like', "%{$request->search}%")->paginate(10);
    return view('list-student', ['students' => $studentData, 'search'=>$request->search]);
}

function deleteMultiple(Request $request) {
  $result =   Student::destroy($request->ids);
if($result){
    return redirect('list');
}

}

}
