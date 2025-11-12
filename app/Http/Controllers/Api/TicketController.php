<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketCreateRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="API Tickets",
 *      description="Descrirption",
 *      @OA\Contact(
 *          email="admin@admin.com"
 *      )
 * )
 */
class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
/**
* @OA\Post(
*     path="/api/tickets",
*     summary="Create ticket",
*     description="Create ticket",
*     tags={"Tickets"},
*
*     @OA\RequestBody(
*         required=true,
*         @OA\JsonContent(
*             required={"name","email","phone","title","description"},
*             @OA\Property(property="name", type="string", example="Name"),
*             @OA\Property(property="email", type="string", format="email", example="admin@admin.com"),
*             @OA\Property(property="phone", type="string", example="+380671234567"),
*             @OA\Property(property="title", type="string", example="Title"),
*             @OA\Property(property="description", type="string", example="Description")
*         )
*     ),
*
*     @OA\Response(
*         response=200,
*         description="Ticket created",
*         @OA\JsonContent(
*             @OA\Property(property="success", type="boolean", example=true),
*             @OA\Property(property="message", type="string", example="Ticket Created Successfully")
*         )
*     ),
*
*     @OA\Response(
*         response=422,
*         description="Error create ticket",
*         @OA\JsonContent(
*             @OA\Property(property="success", type="boolean", example=false),
*             @OA\Property(
*                 property="errors",
*                 type="object",
*                 example={
*                     "name": {"name is required"},
*                     "email": {"is not email format "},
*                     "message": {"Ticket Create Failed"}
*                 }
*             )
*         )
*     )
* )
*/
    public function create(TicketCreateRequest $request)
    {
        $result = TicketService::create($request);
        if ($result === true) {
            return response()->json([
                'success' => true,
                'message' => 'Ticket Created Successfully'
            ]);
        } elseif ($result === false) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'message' => 'Ticket Create Failed'
                ]
            ],422);
        } else {
            return response()->json([
                'success' => false,
                'errors' => [
                    'message' => $result
                ]
            ], 422);
        }
    }

/**
 * @OA\Get(
 *     path="/api/tickets/statistics/{period}",
 *     summary="Get statistics",
 *     description="statistics: today, week або month.",
 *     tags={"Tickets"},
 *
 *     @OA\Parameter(
 *         name="period",
 *         in="path",
 *         required=true,
 *         description="Period statistics",
 *         @OA\Schema(
 *             type="string",
 *             enum={"today", "week", "month"}
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="list tickets",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="title", type="string", example="title"),
 *                 @OA\Property(property="description", type="string", example="description"),
 *                 @OA\Property(property="status", type="string", example="Open"),
 *                 @OA\Property(property="manager_worked_at", type="string", example="12.11.2025 14:33"),
 *                 @OA\Property(property="created_at", type="string", example="2025-11-12T10:33:21.000000Z"),
 *                 @OA\Property(property="customer_name", type="string", example="name"),
 *                 @OA\Property(property="customer_phone", type="string", example="+380671234567"),
 *                 @OA\Property(property="customer_email", type="string", example="admin@admin.com")
 *             )
 *         )
 *     ),
 * )
 */
    public function statistics($period)
    {
        if ($period == 'today') {
            return TicketResource::collection(Ticket::today()->get());
        } elseif ($period == 'week') {
            return TicketResource::collection(Ticket::week()->get());
        } elseif ($period == 'month') {
            return TicketResource::collection(Ticket::month()->get());
        }
        return null;
    }
}
