<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;

class CommercialRequestController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.service_requests');
    }

    public function show($commercialRequest)
    {
        $request = ServiceRequest::where('request_kind', 'commercial')->findOrFail($commercialRequest);

        return redirect()->route('admin.service_request.show', $request);
    }
}
