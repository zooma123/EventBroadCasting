<?php

namespace App\Http\Controllers;

use App\Events\UserEvent;
    use App\Models\User;
    use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

    class UserController extends Controller
    {

    public function index()
        {
 Log::info('About to broadcast event');
    
     try {
        $event = new UserEvent('Public event fired successfully!');
        broadcast($event);
        Log::info('Event broadcasted successfully');
    } catch (\Exception $e) {
        Log::error('Broadcasting failed: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
    }
            return response()->json(['message' => 'User index']);
        }



    }
