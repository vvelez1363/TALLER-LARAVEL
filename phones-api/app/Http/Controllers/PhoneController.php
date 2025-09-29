<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Requests\PhoneRequest;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Phone::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PhoneRequest $request)
    {
        $phone = new Phone();
        $phone->phone_brand = $request->input('phone_brand');
        $phone->phone_model = $request->input('phone_model');
        $phone->phone_price = $request->input('phone_price');
        $phone->phone_display_size = $request->input('phone_display_size');
        $phone->phone_is_smartphone = $request->input('phone_is_smartphone');
        $phone->save();

        return $phone;
    }

    /**
     * Display the specified resource.
     */
    public function show(Phone $phone)
    {
        return $phone;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Phone $phone)
    {
        return $request->all();
        if ($phone->update($request->all())) {
            return response()->json(['success' => true, 'phone' => $phone]);
        }
        return response()->json(['success' => false]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Phone $phone)
    {
        if ($phone->delete()) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}
