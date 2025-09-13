<?php

namespace App\Http\Controllers;

use App\Country;
use App\Course;
use App\University;
use Illuminate\Http\Request;

class CheckController extends Controller
{
    public function index()
    {
        $countries = Country::get();
        $universities = University::with('country', 'course')
            ->orderBy('name', 'asc')
            ->paginate(5);

        return view('search-check', compact('countries', 'universities'));
    }

    public function search(Request $request)
    {
        // University query
        $uni_query = University::with('country', 'course');

        // Sorting universities
        if ($request->filled('sort')) {
            if ($request->sort == 'asc') {
                $uni_query->orderBy('name', 'asc');
            } elseif ($request->sort == 'desc') {
                $uni_query->orderBy('name', 'desc');
            } elseif ($request->sort == 'popularity') {
                $uni_query->orderBy('apply_count', 'desc');
            }
        }

        // Country filter (multiple)
        if ($request->filled('country')) {
            $uni_query->whereIn('country_id', $request->country);
        }

        $universities = $uni_query->paginate(5);

        // If no university selected, return universities partial
        if (!$request->filled('university')) {
            return view('partials.universities', compact('universities'))->render();
        }

        // Course query
        $query = Course::with('university.country');

        // Country filter
        if ($request->filled('country')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->whereIn('country_id', $request->country);
            });
        }

        // University filter
        if ($request->filled('university')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->whereIn('id', $request->university);
            });
        }

        // Degree filter (multiple)
        if ($request->filled('degree')) {
            $query->whereIn('degree', $request->degree);
        }

        // Intake filter (JSON column, multiple)
        if ($request->filled('intake')) {
            foreach ($request->intake as $intake) {
                $query->whereJsonContains('intake', $intake);
            }
        }

        // Course filter (multiple)
        if ($request->filled('course')) {
            $query->whereIn('id', $request->course);
        }

        // Tuition Fee filter
        if ($request->filled('min_fee')) {
            $min = (int) $request->min_fee;
            $max = $request->max_fee ? (int) $request->max_fee : null;

            if ($max) {
                $query->where(function ($q) use ($min, $max) {
                    $q->where('tuition_fee_min', '<=', $max)
                        ->where('tuition_fee_max', '>=', $min);
                });
            } else {
                $query->where('tuition_fee_max', '>=', $min);
            }
        }

        // Course sorting
        if ($request->sort == 'desc') {
            $query->orderBy('title', 'desc');
        } elseif ($request->sort == 'popularity') {
            $query->orderBy('apply_count', 'desc');
        } else {
            $query->orderBy('title', 'asc');
        }

        $course_list = $query->paginate(5);

        return view('partials.courses', compact('course_list'))->render();
    }

    public function count(Request $request)
    {
        // Update course apply count
        if ($request->course_count || $request->course_id) {
            $course_count = $request->course_count + 1;
            $course = Course::whereIn('id', (array)$request->course_id)->get();
            foreach ($course as $c) {
                $c->increment('apply_count');
            }
        }

        // Update university apply count
        if ($request->uni_count || $request->uni_id) {
            $uni_count = $request->uni_count + 1;
            $unis = University::whereIn('id', (array)$request->uni_id)->get();
            foreach ($unis as $uni) {
                $uni->increment('apply_count');
            }
        }

        return redirect()->back();
    }
}
