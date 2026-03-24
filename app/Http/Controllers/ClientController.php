<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Project;
use App\Policies\ClientPolicy;
use App\Services\ClientService;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClientController extends Controller
{
    use AuthorizesRequests;

    protected ClientService $service;
    public function __construct(ClientService $clientService)
    {
        $this->service = $clientService;
        // $this->authorizeResource(Client::class, 'client');
    }
    public function index(){
        $client = Client::all();
        return view('clients.index',compact('client'));
    }
    public function create(){
       $this->authorize('create',Client::class);
       return view('clients.create');
    }
    public function store(ClientRequest $request){
        $this->authorize('create', Client::class);
        $client = $this->service->createClient($request->user(),$request->validated());
        return redirect()->route('clients.index')->with('success', 'Client Created Successfully');
    }
    public function edit(Client $client){
        $this->authorize('update', $client);
        return view('clients.edit',compact('client'));    
    }
    public function update(Client $client,ClientRequest $request){
        $this->authorize('update', $client);
        $this->service->updateClient($client,$request->validated(), auth()->user());
        return redirect()->route('clients.index')->with('success' , 'Client Updated Successfully');
    }
    public function show(Client $client){
        return view('clients.show',compact('client'));
    }
    public function destroy(Client $client){
        $this->authorize('delete', $client);
        $delete = $this->service->deleteClient($client);
        if(!$delete){
            return redirect()->route('clients.index')->with('error','cannot delete client with active projects');
        }
        return redirect()->route('clients.index')->with('success','Client Deleted Successfully');
    }
}
