<?php

namespace App\Http\Controllers\API;

use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Freelancer\SearchRequest;
use App\Models\Category;
use App\Models\FreelancerCategory;
use App\Models\FreelancerDetail;
use App\Models\FreelancerRequest;
use App\Services\UserService;
use App\Trait\TransformData;
use App\Transformers\API\FreelancerTransformer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FreelancerController extends Controller
{
    use TransformData;

    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * @param UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Freelancers List
     *
     * @return JsonResponse
     */
    // public function index(SearchRequest $request): JsonResponse
    // {
    //     $validatedRequest = $request->validated();

    //     $conditions = [
    //         ['user_type', '=', UserTypeEnum::FREELANCER->value],
    //         ['status', '=', UserStatus::ACTIVE->value],
    //         ['temporary_disabled', '=', false],
    //         ['id', '!=', Auth::id()]
    //     ];

    //     $query = $this->service->repository->model->newQuery()->where($conditions);

    //     if (isset($validatedRequest['keyword'])) {
    //         if (is_numeric($validatedRequest['keyword'])) {
    //             $query->where('id', 'like', '%' . (int)$validatedRequest['keyword'] . '%');
    //         } else {
    //             $query->where('name', 'like', '%' . $validatedRequest['keyword'] . '%');
    //         }
    //     }

    //     if (isset($validatedRequest['category_id'])) {
    //         $query->whereHas('freelancerDetail', function ($q) use ($validatedRequest): void {
    //             $q->where('category_id', '=', $validatedRequest['category_id']);
    //         });
    //     }

    //     $relations = ['location', 'freelancerDetail.category', 'portfolio'];
    //     $freelancers = $query->with($relations)->get();

    //     return $this->returnJsonResponse(
    //         data: $this->transformCollection($freelancers, new FreelancerTransformer())['data'],
    //         onlyData: true
    //     );
    // }

    public function index(SearchRequest $request): JsonResponse
    {
        $validatedRequest = $request->validated();

        $conditions = [
            ['user_type', '=', UserTypeEnum::FREELANCER->value],
            ['status', '=', UserStatus::ACTIVE->value],
            ['temporary_disabled', '=', false],
            ['id', '!=', Auth::id()]
        ];

        $query = $this->service->repository->model->newQuery()->where($conditions);

        // search by name + category name
        if (isset($validatedRequest['keyword'])) {
            $keyword = $validatedRequest['keyword'];

            if (is_numeric($keyword)) {
                $query->where('id', 'like', '%' . (int)$keyword . '%');
            } else {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', '%' . $keyword . '%')
                        ->orWhereHas('freelancerDetail.category', function ($cat) use ($keyword) {
                            $cat->where('name', 'like', '%' . $keyword . '%');
                        });
                });
            }
        }


        // Filter by category_id
        if (isset($validatedRequest['category_id'])) {
            $query->whereHas('freelancerDetail', function ($q) use ($validatedRequest): void {
                $q->where('category_id', '=', $validatedRequest['category_id']);
            });
        }

        $relations = ['location', 'freelancerDetail.category', 'portfolio'];
        $freelancers = $query->with($relations)->get();

        return $this->returnJsonResponse(
            data: $this->transformCollection($freelancers, new FreelancerTransformer())['data'],
            onlyData: true
        );
    }


    /**
     * Freelancer Details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id = 0): JsonResponse
    {
        $freelancer = $this->service->findOrFail($id, ['portfolio', 'reviews', 'freelancerDetail']);
        return $this->returnJsonResponse(
            data: $this->transformModel($freelancer, new FreelancerTransformer())['data'],
            onlyData: true,
        );
    }


    /**
     * Freelancer Details aganst category 
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getFreelancersByCategory(Request $request)
    {
        try {
    
            $categoryName = $request->input('categoryName');
            $cityId     = $request->input('city_id');
    
            // Base Query
            $query = FreelancerDetail::with([
                'user:id,name,profile_picture,status,city_id,phone,email,user_type,country_id',
                'user.city:id,name,latitude,longitude',
                'user.country:id,name,emoji,phonecode',
                'category:id,name,icon',
                'user.reviews:id,taker_id,rating',
            ])
            ->whereHas('user', function ($q) {
                $q->where('status', 'active');
            });
    
            // City Filter
            if (!empty($cityId)) {
                $query->whereHas('user', function ($q) use ($cityId) {
                    $q->where('city_id', $cityId);
                });
            }
    
            // Category Filter
            // if (!empty($categoryName)) {
            //     $query->whereHas('category', function ($q) use ($categoryName) {
            //         $q->where('name', $categoryName);
            //     });
            // }
            if (!empty($categoryName)) {
                $query->whereHas('category', function ($q) use ($categoryName) {
                    $q->where('name', 'like', "%{$categoryName}%");
                });
            }
    
            // Execute Query
            $freelancers = $query->get();
    
            // Format Response
            $freelancers = $freelancers->map(function ($freelancer) {
    
                // Get freelancer_request row
                $freelancerRequest = FreelancerRequest::where('user_id', $freelancer->user_id)->first();
    
                // Rating
                $ratings = $freelancer->user->reviews->pluck('rating');
                $averageRating = $ratings->count() ? round($ratings->avg(), 1) : 0;
    
                return [
                    // USER
                    'freelancer_id' => $freelancer->id,
                    'id'            => $freelancer->user->id,
                    'name'          => $freelancer->user->name,
                    'phone'         => $freelancer->user->phone,
                    'email'         => $freelancer->user->email,
                    'user_type'     => $freelancer->user->user_type,
                    'current_status'=> $freelancer->user->freelancer_current_status,
                    'fcm_token'     => "",
                    'profile_picture' => $freelancer->user->profile_picture_url,
                    'temporary_disabled' => $freelancer->user->temporary_disabled,
                    'freelancer_profile_update_request'=> "",
    
                    // COUNTRY
                    'country_id'      => $freelancer->user->country_id,
                    'country_name'    => $freelancer->user->country->name ?? null,
                    'country_emoji'   => $freelancer->user->country->emoji ?? null,
                    'phone_code'      => $freelancer->user->country->phonecode ?? null,
    
                    // FREELANCER REQUEST
                    'freelancer_request_status' => $freelancerRequest->status ?? null,
                    'freelancer_request_note'   => $freelancerRequest->note ?? null,
                    'freelancer_profile_update_request' => $freelancerRequest->status ?? null,
    
                    // FREELANCER DETAILS
                    'about'           => $freelancer->about,
                    'whatsapp_number' => $freelancer->whatsapp_number,
    
                    // CATEGORY
                    'category_id'     => $freelancer->category->id ?? null,
                    'category_name'   => $freelancer->category->name ?? null,
                    'category_icon'   => $freelancer->category->icon_url,
    
                    // CITY
                    'city_id'       => $freelancer->user->city_id,
                    'city_name'     => $freelancer->user->city->name ?? null,
                    'latitude'      => $freelancer->user->city->latitude ?? null,
                    'longitude'     => $freelancer->user->city->longitude ?? null,
    
                    // OTHERS
                    'rating'         => $averageRating,
                    'promoted'       => $freelancer->promoted ?? 'Not Promoted',
                    'price'          => (int) ($freelancer->price ?? 0),
                    'cover_picture'  => $freelancer->cover_picture,
                ];
            })
            ->sortByDesc(fn($f) => [
                $f['promoted'] === 'Promoted' ? 1 : 0,
                $f['rating']
            ])
            ->values();
    
            return response()->json([
                'status'  => true,
                'message' => 'Freelancers fetched successfully',
                'data'    => $freelancers
            ]);
    
        } catch (\Exception $e) {
    
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    



    public function getFreelancersrating(Request $request)
    {
        try {


            $query = FreelancerDetail::with([
                'user:id,name,profile_picture,status', // status include kiya
                'category:id,name,icon',
                'user.reviews:id,taker_id,rating'
            ])->whereHas('user', function ($q) {
                $q->where('status', 'active');
            });


            // Query execute
            $freelancers = $query->get();

            // Rating calculate + sort with promoted first
            $freelancers = $freelancers->map(function ($freelancer) {
                $ratings = $freelancer->user && $freelancer->user->reviews
                    ? $freelancer->user->reviews->pluck('rating')
                    : collect([]);

                $averageRating = $ratings->count() ? round($ratings->avg(), 1) : 0;

                return [
                    'id'               => $freelancer->user->id,
                    'freelancer_id'    => $freelancer->id,
                    'name'             => $freelancer->user->name ?? 'N/A',
                    'profile_picture'  => $freelancer->user->profile_picture_url,
                    'category_id'      => $freelancer->category->id ?? null,
                    'category_name'    => $freelancer->category->name ?? null,
                    'category_icon'    => $freelancer->category->icon_url,
                    'rating'           => $averageRating,
                    'promoted'         => $freelancer->promoted ?? 'Not Promoted',
                   'price' => (int) ($freelancer->price ?? 0),
                    'cover_picture'    => $freelancer->cover_picture,
                    // 'status'            => $freelancer->user->status,
                    // 'promoted_date' => $freelancer->promoted_date ?? null,
                ];
            })
                ->sortByDesc(function ($freelancer) {
                    // Pehle promoted freelancers, phir rating ke hisaab se
                    return [
                        $freelancer['promoted'] === 'Promoted' ? 1 : 0,
                        $freelancer['rating'],
                    ];
                })
                ->values(); // reindex collection

            return response()->json([
                'status'  => true,
                'message' => 'Freelancers fetched successfully',
                'data'    => $freelancers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get category By rating
     *
     * @return JsonResponse
     */

    public function getCategoryByRating()
    {
        try {
            // Sab categories load karo with their freelancers and reviews
            $categories = FreelancerCategory::with([
                'freelancers.user.reviews' // nested relationships
            ])->get();

            // Map aur rating calculate karo har category ke freelancers ke base par
            $categories = $categories->map(function ($category) {
                // Har category ke sab freelancers ke sab reviews collect karo
                $allRatings = collect();

                foreach ($category->freelancers as $freelancer) {
                    if ($freelancer->user && $freelancer->user->reviews) {
                        $allRatings = $allRatings->merge(
                            $freelancer->user->reviews->pluck('rating')
                        );
                    }
                }

                $averageRating = $allRatings->count() ? round($allRatings->avg(), 1) : 0;
                $totalReviews  = $allRatings->count();

                return [
                    'id'   => $category->id,
                    'name' => $category->name,
                    'icon_url' => $category->icon_url ?? null,
                    'avg_rating'    => $averageRating,
                    'total_reviews' => $totalReviews,
                ];
            });

            // Sort: highest-rated categories first, then by total reviews
            $categories = $categories->sortByDesc(function ($category) {
                return [
                    $category['avg_rating'],
                    $category['total_reviews']
                ];
            })->values(); // reindex

            return response()->json($categories, 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
