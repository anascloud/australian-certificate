<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        $categories = Category::all();
        $courses = Course::all();
        $categoryById = Category::select('id', 'name')->pluck('name','id')->toArray();
        return view('frontend.welcome', compact('reviews', 'setting','categories','courses', 'categoryById'));
    }
    public function about()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.about',compact('setting', 'reviews'));
    }

    public function contact()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.contact',compact('setting', 'reviews'));
    }
    public function faq()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.faq',compact('setting', 'reviews'));
    }
    public function policyAndProcedure()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.policyAndProcedure',compact('setting', 'reviews'));
    }
    public function complaintsAndAppealsPolicy ()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.complaintsAndAppealsPolicy ',compact('setting', 'reviews'));
    }
    public function learningResourcesPolicy  ()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.learningResourcesPolicy  ',compact('setting', 'reviews'));
    }
    public function reassessmentPolicy()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.reassessmentPolicy',compact('setting', 'reviews'));
    }
    public function scheduleOfAdministrativeFees()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.scheduleOfAdministrativeFees',compact('setting', 'reviews'));
    }
    public function refundCancellationPolicy()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.refundCancellationPolicy',compact('setting', 'reviews'));
    }
    public function enrolment()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.enrolment',compact('setting', 'reviews'));
    }
    public function courseList()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        $courses = Course::all();
        $categories = Category::all();
        return view('frontend.course',compact('setting', 'reviews','courses','categories'));
    }
    public function singleCategory($id)
    {   
        $setting = Setting::find(1);
        $category = Category::find($id);
        $courses = Course::where('category_id', $id)->get();
        return view('frontend.single-category', compact('setting','category','courses'));
    }
    public function singleCourse($id)
    {   
        $setting = Setting::find(1);
        $course = Course::find($id);
        $categoryById = Category::select('id', 'name')->pluck('name','id')->toArray();
        return view('frontend.course-details', compact('setting','course','categoryById'));
    }
    public function workPlacement()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.work-placement', compact('setting','reviews'));
    }
    public function application()
    {   
        $setting = Setting::find(1);
        $reviews = Review::latest()->take(10)->get();
        return view('frontend.application', compact('setting','reviews'));
    }
    // public function contact(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name'    => 'required|string|max:255',
    //         'phone'   => 'required|string|max:20',
    //         'email'   => 'required|email|max:255',
    //         'message' => 'required|string|max:2000',
    //     ]);

    //     Contact::create($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Message sent successfully'
    //     ]);
    // }
}
