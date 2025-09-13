<?php

namespace App\Http\Controllers;

use App\Country;
use App\Course;
use App\University;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        $countries = Country::get();
        $universities = University::with('country', 'course')->orderBy('name', 'asc')->paginate(5);
        // $universities = University::with('country', 'course')->orderBy('name', 'asc')->get();
        // return view('search', compact('countries', 'universities'));
        return view('search-check', compact('countries', 'universities'));
    }
    public function search(Request $request)
    {
        $uni_query = University::with('country', 'course');

        if ($request->filled('sort')) {


            // $uni_query->orderBy('name', $request->sort);

            if ($request->sort == 'asc') {
                $uni_query->orderBy('name', 'asc');
            } elseif ($request->sort == 'desc') {
                $uni_query->orderBy('name', 'desc');
            } elseif ($request->sort == 'popularity') {
                $uni_query->orderBy('apply_count', 'desc'); // higher popularity first
            }

            // return view('partials.universities', compact('universities'));
        }


        //If country is selected but no university
        if ($request->filled('country')) {

            $uni_query->where('country_id', $request->country);
        }

        $universities = $uni_query->paginate(5);
        // $universities = $uni_query->get();

        if (!$request->filled('university')) {
            // return response()->json([
            //     'universities' => view('partials.universities', compact('universities'))->render(),
            // ]);

            return view('partials.universities', compact('universities'))->render();
            // return view('partials.universities', compact('universities'));
        }



        $query = Course::with('university.country');

        if ($request->filled('country')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('country_id', $request->country);
            });
        }

        if ($request->filled('university')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('id', $request->university);
            });
        }

        if ($request->filled('intake')) {
            $query->whereJsonContains('intake', $request->intake);
        }
        if ($request->filled('course')) {
            $query->where('id', $request->course);
        }
        if ($request->filled('degree')) {
            $query->where('degree', $request->degree);
        }

        // Tuition Fee filter
        if ($request->filled('min_fee')) {
            $min = (int) $request->min_fee;
            $max = $request->max_fee ? (int) $request->max_fee : null;

            if ($max) {
                // overlap condition
                $query->where(function ($q) use ($min, $max) {
                    $q->where('tuition_fee_min', '<=', $max)
                        ->where('tuition_fee_max', '>=', $min);
                });
            } else {
                // only "above X" case
                $query->where('tuition_fee_max', '>=', $min);
            }
        }

        if ($request->sort == 'desc') {

            $query->orderBy('title', 'desc');
        } elseif ($request->sort == 'popularity') {
            $query->orderBy('apply_count', 'desc');
        } else {
            $query->orderBy('title', 'asc');
        }


        $course_list = $query->paginate(5);
        // $course_list = $query->get();

        // return response()->json(['courses'      => view('partials.courses', compact('course_list'))->render(),]);

        return view('partials.courses', compact('course_list'))->render();


        // }
        // return view('search', compact('countries', 'universities', 'courses', 'course_list'))->render();
        // return response()->json($results);
    }

    public function count(Request $request)
    {
        // dd($request);
        if ($request->course_count || $request->course_id) {

            $course_count = $request->course_count + 1;
            $course = Course::where('id', $request->course_id)->first();

            $course->update([
                'apply_count' => $course_count
            ]);
        }
        $uni_count = $request->uni_count + 1;
        $uni = University::where('id', $request->uni_id)->first();
        $uni->update([
            'apply_count' => $uni_count
        ]);

        return redirect()->back();
    }
}
