<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OAT;

#[OAT\Info(
    version: "1.0.0",
    title: "Courses API Documentation",
    description: "Courses API Documentation",
    contact: new OAT\Contact(email: "admin@z-chain.com")
)]
#[OAT\Server(
    url: "http://localhost:8000",
    description: "Local API Server"
)]
class Controller extends BaseController
{
    //
}
