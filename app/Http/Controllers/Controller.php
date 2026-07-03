<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Product Manager API",
 *     version="1.0.0",
 *     description="API for managing products, categories, and authentication."
 * )
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="apiKey",
 *     in="header",
 *     name="Authorization",
 *     description="Enter token in format (Bearer <token>)"
 * )
 * @OA\Server(url="/", description="API server")
 */
abstract class Controller
{
    //
}
