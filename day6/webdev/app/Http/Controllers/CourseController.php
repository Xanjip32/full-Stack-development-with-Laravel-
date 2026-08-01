<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index()
    {
        $courses = Course::all();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $course = new Course;
        $course->name = $request->name;
        $course->price = $request->price;
        $course->save();

        return redirect('/courses')->with('success', 'Course created!');
    }

    public function edit($id)
    {
        $course = Course::find($id);

        return view('courses.edit', compact('course'));
    }

    public function update($id, Request $request)
    {
        $course = Course::find($id);
        $course->name = $request->name;
        $course->price = $request->price;
        $course->save();

        return redirect('/courses')->with('success', 'Course updated!');
    }

    public function delete($id)
    {
        Course::find($id)->delete();

        return redirect('/courses')->with('success', 'sucessfully deleted');
    }
}
