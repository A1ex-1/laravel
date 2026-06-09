<?php

namespace App\Http\Controllers;
use App\Models\Diary;
use Illuminate\Http\Request;

class DiariesController extends Controller
{
    public function index()
    {
        $diaries = Diary::all();
        return view("diaries.index", compact("diaries"));
    }
    public function show(Diary $diaries) {
        return view("diaries.show", compact("diaries"));

    }
    public function create() {
        return view("diaries.create");
    }
     public function store(Request $request) {
        $validated = $request->validate([
            "title"=> ["required", "max:50"],
            "body" => ["required", "max:255"],
            "dates" => ["required", "date"]
        ]);
        Diary::create([
            "title" => $request->title,
            "body" => $request->body,
            "dates" => $request->dates,
        ]);
        
        return redirect("/diaries");

    }
    public function update(Request $request, Diary $diaries){
        $validated = $request->validate([
            "title"=> ["required", "max:50"],
            "body" => ["required", "max:255"]
        ]);
        $diaries->title = $validated["title"];
        $diaries->body = $validated["body"];
        $diaries->save();
        return redirect("/diaries/");
    }
}
