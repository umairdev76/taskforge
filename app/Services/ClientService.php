<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;

class ClientService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createClient(User $user,array $data){
        $data['created_by'] = $user->id;
        return Client::create($data);
    }
    public function updateClient(Client $client,array $data,User $user){
        return $client->update($data);
    }
    public function deleteClient(Client $client){
        if($client->projects()->whereNull('archived_at')->exists()){
            return false;
        }
        return $client->delete();
    }
}
