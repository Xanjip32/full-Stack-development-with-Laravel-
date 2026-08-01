<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    //
    public function index()
    {
        $admissions = Admission::all();

        return view('admission.index', compact('admissions'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('admission.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $admissions = new Admission;
        $admissions->name = $request->name;
        $admissions->course_id = $request->course_id;
        $admissions->save();

        return redirect('/admission')->with('success', 'Admission created!');
    }

    public function edit($id)
    {
        $admissions = Admission::find($id);

        return view('admission.edit', compact('admission'));
    }

    public function update($id, Request $request)
    {
        $admissions = Admission::find($id);
        $admissions->name = $request->name;
        $admissions->course_name = $request->course_name;
        $admissions->save();

        return redirect('/admission')->with('success', 'Admission updated!');
    }

    public function delete($id)
    {
        Admission::find($id)->delete();

        return redirect('/admission')->with('success', 'sucessfully deleted');
    }
}
