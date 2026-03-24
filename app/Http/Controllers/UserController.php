<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    protected UserService $service;

    public function __construct(UserService $userService)
    {
        $this->service = $userService;
    }

    public function index()
    {
        $this->authorize('viewAny', User::class);
        $user = User::all();

        return view('users.index', compact('user'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        $this->authorize('create', User::class);
        $this->service->createUser($request->validated(), $request->user());

        return redirect()->route('users.index')->with('success', 'User Created Successfully');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);
        $this->service->updateUser($user, $request->validated(), $request->user());

        return redirect()->route('users.index')->with('success', 'User Updated Successfully');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $deleted = $this->service->deleteUser($user, auth()->user());

        if (! $deleted) {
            return redirect()->route('users.index')->with('error', 'You cannot delete your own account');
        }

        return redirect()->route('users.index')->with('success', 'User Deleted Successfully');
    }
}
