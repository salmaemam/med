<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait PaginationTrait
{
    use ApiResponseTrait;
    public function ResponsePaginated( $collection , $resource){

        return $this->respondWithArray(
            $resource::collection($this->paginateCount($collection , 10))->response()->getData(true)
        );
    }

    public function Paginate( $collection , $resource){

        return $resource::collection($this->paginateCount($collection , 10))->response()->getData(true);
    }


    protected function paginateCount($collection , $itemsPerPage)
    {

        $request = request();
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', $itemsPerPage);
        $offset = ($page - 1) * $perPage;

        $paginated = new LengthAwarePaginator(
            $collection->slice($offset, $perPage)->values(),
            $collection->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $paginated;
    }
}