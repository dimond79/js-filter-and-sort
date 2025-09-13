<?php

namespace App\Http\Controllers;

use App\Course;
use App\University;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function getUniversities($country_id)
    {
        return response()->json(University::where('country_id', $country_id)->get());
    }

    public function getDegree($university_id)
    {
        // $course = Course::where('university_id', $university_id)->get();
        // return response()->json($course->degree);
        return response()->json(Course::where('university_id', $university_id)->get()->unique('degree')->values());
    }


    // public function getCourses($degree)
    // {
    //     $sam = Course::where('degree', $degree)->get();
    //     // dd($sam);
    //     return response()->json(Course::where('degree', $degree)->get());
    // }

    public function getIntakes(Request $request)
    {
        // $course = Course::find($course_id);
        // return response()->json(json_decode($course->intake));

        $monthOrder = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $courses = Course::where('university_id', $request->university_id)
            ->where('degree', $request->degree)
            ->get(['intake']);
        // Decode intake for each course
        $intakes = $courses->flatMap(function ($course) {
            return json_decode($course->intake, true);
        })->unique()
            ->sortBy(function ($month) use ($monthOrder) {
                return array_search($month, $monthOrder);
            })->values();
        // dd($intakes);
        return response()->json($intakes);
    }

    public function getCourses(Request $request)
    {
        // dd($request);
        $courses = Course::where('university_id', $request->university_id)
            ->where('degree', $request->degree)
            ->whereJsonContains('intake', $request->intake)
            ->get();

        // dd($courses);

        return response()->json($courses);
    }


    // public function getDegree($course_id)
    // {
    //     $course = Course::find($course_id);
    //     return response()->json($course->degree);
    // }
}
