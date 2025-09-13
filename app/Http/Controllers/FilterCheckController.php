<?php

namespace App\Http\Controllers;

use App\Course;
use App\University;
use Illuminate\Http\Request;

class FilterCheckController extends Controller
{
    // Get universities for selected countries (array)
    public function getUniversities(Request $request)
    {
        $countries = $request->input('countries', []); // array of country IDs
        $universities = University::whereIn('country_id', $countries)->get();
        return response()->json($universities);
    }

    // Get unique degrees for selected universities (array)
    public function getDegrees(Request $request)
    {
        $universities = $request->input('universities', []); // array of university IDs
        $courses = Course::whereIn('university_id', $universities)->get();
        $degrees = $courses->unique('degree')->values()->pluck('degree'); // unique degrees
        return response()->json($degrees);
    }

    // Get intakes for selected universities and degrees (arrays)
    public function getIntakes(Request $request)
    {
        $universities = $request->input('universities', []);
        $degrees = $request->input('degrees', []);

        $monthOrder = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $courses = Course::whereIn('university_id', $universities)
            ->whereIn('degree', $degrees)
            ->get(['intake']);

        $intakes = $courses->flatMap(function ($course) {
            return json_decode($course->intake, true);
        })->unique()
            ->sortBy(function ($month) use ($monthOrder) {
                return array_search($month, $monthOrder);
            })->values();

        return response()->json($intakes);
    }

    // Get courses for selected universities, degrees, and intakes (arrays)
    public function getCourses(Request $request)
    {
        $universities = $request->input('universities', []);
        $degrees = $request->input('degrees', []);
        $intakes = $request->input('intakes', []);

        $query = Course::whereIn('university_id', $universities)
            ->whereIn('degree', $degrees);

        if (!empty($intakes)) {
            foreach ($intakes as $intake) {
                $query->whereJsonContains('intake', $intake);
            }
        }

        $courses = $query->get();

        return response()->json($courses);
    }
}
