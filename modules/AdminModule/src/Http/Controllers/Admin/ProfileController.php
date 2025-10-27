<?php

namespace Appetiser\Admin\Http\Controllers\Admin;

use Appetiser\Admin\Http\Controllers\Controller;
use Appetiser\Admin\Http\Requests\AdminRequest;
use Appetiser\Admin\Http\Resources\AdminResource;
use Appetiser\Admin\Models\Admin;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return AdminResource::make(admin());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminRequest $request, Admin $admin)
    {
        return DB::transaction(function () use ($request, $admin) {
            $admin->update($request->validated());

            return AdminResource::make($admin);
        });
    }
}
