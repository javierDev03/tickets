<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Api\V1\Requests\StoreuserRequest;
use App\Http\Api\V1\Requests\UpdateuserRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\user;

class UsersController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('tickets')){
            return UserResource::collection(user::with('tickets')->paginate());
        }
        return UserResource::collection(user::paginate());
    }

    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreuserRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(user $user)
    {
        if ($this->include('tickets')){
            return new UserResource($user->load('tickets'));
        }
        return new UserResource($user);
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateuserRequest $request, user $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user $user)
    {
        //
    }
}
