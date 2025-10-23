<?php

namespace App\Http\Controllers;

use App\Enums\MessageFr;
use App\Http\Requests\StoreCompteRequest;
use App\Http\Requests\UpdateCompteRequest;
use App\Models\Compte;
use App\Traits\RestResponse;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="Bank Account Management API",
 *     version="1.0.0",
 *     description="API for managing bank accounts in a Laravel application"
 * )
 *
 * @OA\Tag(
 *     name="Comptes",
 *     description="API Endpoints for managing bank accounts"
 * )
 *
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="string", description="User ID"),
 *     @OA\Property(property="nom", type="string", description="User last name"),
 *     @OA\Property(property="prenom", type="string", description="User first name"),
 *     @OA\Property(property="email", type="string", format="email", description="User email"),
 *     @OA\Property(property="email_verified_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Compte",
 *     type="object",
 *     @OA\Property(property="id", type="string", description="Account ID"),
 *     @OA\Property(property="numero_compte", type="string", description="Account number"),
 *     @OA\Property(property="solde", type="number", format="float", description="Account balance"),
 *     @OA\Property(property="type_compte", type="string", enum={"epargne", "cheque"}, description="Account type"),
 *     @OA\Property(property="status_compte", type="string", enum={"active", "bloque"}, description="Account status"),
 *     @OA\Property(property="telephone", type="string", description="Phone number"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="CompteWithUser",
 *     type="object",
 *     allOf={
 *         @OA\Schema(ref="#/components/schemas/Compte"),
 *         @OA\Property(property="user", ref="#/components/schemas/User")
 *     }
 * )
 *
 * @OA\Schema(
 *     schema="PaginatedComptesResponse",
 *     type="object",
 *     @OA\Property(property="current_page", type="integer"),
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/CompteWithUser")),
 *     @OA\Property(property="first_page_url", type="string", nullable=true),
 *     @OA\Property(property="from", type="integer", nullable=true),
 *     @OA\Property(property="last_page", type="integer"),
 *     @OA\Property(property="last_page_url", type="string", nullable=true),
 *     @OA\Property(property="links", type="array", @OA\Items(type="object")),
 *     @OA\Property(property="next_page_url", type="string", nullable=true),
 *     @OA\Property(property="path", type="string"),
 *     @OA\Property(property="per_page", type="integer"),
 *     @OA\Property(property="prev_page_url", type="string", nullable=true),
 *     @OA\Property(property="to", type="integer", nullable=true),
 *     @OA\Property(property="total", type="integer")
 * )
 */
class CompteController extends Controller
{
    use RestResponse;

    /**
     * @OA\Get(
     *     path="/api/comptes",
     *     tags={"Comptes"},
     *     summary="List all accounts with optional filters",
     *     description="Retrieve a paginated list of bank accounts with optional filtering by account number, user name, type, and status",
     *     @OA\Parameter(
     *         name="numero_compte",
     *         in="query",
     *         description="Filter by account number (partial match)",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="nom_user",
     *         in="query",
     *         description="Filter by user name (partial match)",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="Filter by account type",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *             enum={"epargne", "cheque"}
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filter by account status",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *             enum={"active", "bloque"}
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort field",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *             enum={"dateCreation", "numero_compte", "solde", "type_compte", "status_compte"},
     *             default="created_at"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort order",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *             enum={"asc", "desc"},
     *             default="desc"
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
         required=false,
         @OA\Schema(type="integer", default=1)
     ),
     @OA\Response(
         response=200,
         description="Successful operation",
         @OA\JsonContent(
             @OA\Property(property="success", type="boolean", example=true),
             @OA\Property(property="message", type="string", example="Comptes récupérés avec succès"),
             @OA\Property(property="data", ref="#/components/schemas/PaginatedComptesResponse")
         )
     )
 )
 */
    public function index(Request $request)
    {
        $query = Compte::with('user');

        if ($request->has('numero_compte') && !empty($request->numero_compte)) {
            $query->where('numero_compte', 'like', '%' . $request->numero_compte . '%');
        }

        if ($request->has('nom_user') && !empty($request->nom_user)) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->nom_user . '%');
            });
        }

        if ($request->has('type') && !empty($request->type)) {
            $query->where('type_compte', $request->type);
        }

        if ($request->has('statut') && !empty($request->statut)) {
            $query->where('status_compte', $request->statut);
        }

        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');

        $sortFields = [
            'dateCreation' => 'created_at',
            'numero_compte' => 'numero_compte',
            'solde' => 'solde',
            'type_compte' => 'type_compte',
            'status_compte' => 'status_compte',
        ];

        $sortField = $sortFields[$sort] ?? 'created_at';
        $query->orderBy($sortField, $order);

        $perPage = $request->get('limit', 10);
        $page = $request->get('page', 1);

        $comptes = $query->paginate($perPage, ['*'], 'page', $page);

        return $this->successResponse($comptes, MessageFr::COMPTES_RETRIEVED->value);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * @OA\Post(
     *     path="/api/comptes",
     *     tags={"Comptes"},
     *     summary="Create a new account",
     *     description="Create a new bank account with the provided information",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"solde", "type_compte", "status_compte", "telephone"},
     *             @OA\Property(property="solde", type="number", format="float", description="Account balance", minimum=0),
     *             @OA\Property(property="type_compte", type="string", enum={"epargne", "cheque"}, description="Account type"),
     *             @OA\Property(property="status_compte", type="string", enum={"active", "bloque"}, description="Account status"),
     *             @OA\Property(property="telephone", type="string", description="Phone number (Senegalese format)", example="+221771234567")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Account created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Compte créé avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/CompteWithUser")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Erreur de validation"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function store(StoreCompteRequest $request)
    {
        $validated = $request->validated();

        $compte = Compte::create($validated);

        return $this->successResponse($compte->load('user'), MessageFr::COMPTE_CREATED->value, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/comptes/{compte}",
     *     tags={"Comptes"},
     *     summary="Get a specific account",
     *     description="Retrieve details of a specific bank account by ID",
     *     @OA\Parameter(
     *         name="compte",
     *         in="path",
     *         description="Account ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Account retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Compte récupéré avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/CompteWithUser")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Account not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Ressource non trouvée")
     *         )
     *     )
     * )
     */
    public function show(Compte $compte)
    {
        return $this->successResponse($compte->load('user'), MessageFr::COMPTE_RETRIEVED->value);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Compte $compte)
    {
        //
    }

    /**
     * @OA\Put(
     *     path="/api/comptes/{compte}",
     *     tags={"Comptes"},
     *     summary="Update an account",
     *     description="Update an existing bank account with the provided information",
     *     @OA\Parameter(
     *         name="compte",
     *         in="path",
     *         description="Account ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="numero_compte", type="string", description="Account number (must be unique)"),
     *             @OA\Property(property="solde", type="number", format="float", description="Account balance", minimum=0),
     *             @OA\Property(property="type_compte", type="string", enum={"epargne", "cheque"}, description="Account type"),
     *             @OA\Property(property="status_compte", type="string", enum={"active", "bloque"}, description="Account status"),
     *             @OA\Property(property="telephone", type="string", description="Phone number (Senegalese format)", example="+221771234567")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Account updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Compte modifié avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/CompteWithUser")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Account not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Ressource non trouvée")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Erreur de validation"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     * @OA\Patch(
     *     path="/api/comptes/{compte}",
     *     tags={"Comptes"},
     *     summary="Partially update an account",
     *     description="Partially update an existing bank account with the provided information",
     *     @OA\Parameter(
     *         name="compte",
     *         in="path",
     *         description="Account ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="numero_compte", type="string", description="Account number (must be unique)"),
     *             @OA\Property(property="solde", type="number", format="float", description="Account balance", minimum=0),
     *             @OA\Property(property="type_compte", type="string", enum={"epargne", "cheque"}, description="Account type"),
     *             @OA\Property(property="status_compte", type="string", enum={"active", "bloque"}, description="Account status"),
     *             @OA\Property(property="telephone", type="string", description="Phone number (Senegalese format)", example="+221771234567")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Account updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Compte modifié avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/CompteWithUser")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Account not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Ressource non trouvée")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Erreur de validation"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function update(UpdateCompteRequest $request, Compte $compte)
    {
        $validated = $request->validated();

        $compte->update($validated);

        return $this->successResponse($compte->load('user'), MessageFr::COMPTE_UPDATED->value);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Compte $compte)
    {
        //
    }
}
