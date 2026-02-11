@php
    echo "<?php".PHP_EOL;
@endphp

namespace {{ $config->namespaces->apiController }};

use {{ $config->namespaces->apiRequest }}\Create{{ $config->modelNames->name }}APIRequest;
use {{ $config->namespaces->apiRequest }}\Update{{ $config->modelNames->name }}APIRequest;
use {{ $config->namespaces->model }}\{{ $config->modelNames->name }};
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use {{ $config->namespaces->app }}\Http\Controllers\Controller;

{!! $docController !!}
class {{ $config->modelNames->name }}APIController extends Controller
{
    {!! $docIndex !!}
    public function index(Request $request): JsonResponse
    {
        $model = new {{ $config->modelNames->name }}();
        $query = $model->newQuery();
        $columns = Schema::getColumnListing($model->getTable());

        if ($search = $request->get('search')) {
            $searchableColumns = $columns;
            if ($request->get('search_columns')) {
                $requestedColumns = is_array($request->get('search_columns'))
                    ? $request->get('search_columns')
                    : explode(',', (string) $request->get('search_columns'));
                $searchableColumns = array_values(array_intersect($columns, $requestedColumns));
            }

            $query->where(function ($subQuery) use ($searchableColumns, $search) {
                foreach ($searchableColumns as $column) {
                    $subQuery->orWhere($column, 'LIKE', '%' . $search . '%');
                }
            });
        }

        $filters = $request->get('filters', []);
        if (is_array($filters)) {
            foreach ($filters as $column => $value) {
                if (in_array($column, $columns, true) && $value !== null && $value !== '') {
                    $query->where($column, $value);
                }
            }
        }

        $perPage = (int) $request->get('per_page', 15);
        if ($perPage <= 0) {
            $perPage = 15;
        }
        ${{ $config->modelNames->camelPlural }} = $query->paginate($perPage)->appends($request->query());
        @if($config->options->localized)
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camelPlural }}->items(),
            'meta' => [
                'current_page' => ${{ $config->modelNames->camelPlural }}->currentPage(),
                'per_page' => ${{ $config->modelNames->camelPlural }}->perPage(),
                'total' => ${{ $config->modelNames->camelPlural }}->total(),
                'last_page' => ${{ $config->modelNames->camelPlural }}->lastPage(),
            ],
            'message' => __('messages.retrieved', ['model' => __('models/{{ $config->modelNames->camelPlural }}.plural')])
        ]);
        @else
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camelPlural }}->items(),
            'meta' => [
                'current_page' => ${{ $config->modelNames->camelPlural }}->currentPage(),
                'per_page' => ${{ $config->modelNames->camelPlural }}->perPage(),
                'total' => ${{ $config->modelNames->camelPlural }}->total(),
                'last_page' => ${{ $config->modelNames->camelPlural }}->lastPage(),
            ],
            'message' => 'Testes retrieved successfully'
        ]);
        @endif
    }

    {!! $docStore !!}
    public function store(Create{{ $config->modelNames->name }}APIRequest $request): JsonResponse
    {
        $input = $request->all();

        /** @var {{ $config->modelNames->name }} ${{ $config->modelNames->camel }} */
        ${{ $config->modelNames->camel }} = {{ $config->modelNames->name }}::create($input);

        @if($config->options->localized)
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => __('messages.saved', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
        ]);
        @else
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => '{{ $config->modelNames->human }} saved successfully'
        ]);
        @endif
    }

    {!! $docShow !!}
    public function show($id): JsonResponse
    {
        /** @var {{ $config->modelNames->name }} ${{ $config->modelNames->camel }} */
        ${{ $config->modelNames->camel }} = {{ $config->modelNames->name }}::find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            @if($config->options->localized)
            return response()->json([
                'success' => false,
                'message' => __('messages.not_found', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
            ],404);
            @else
            return response()->json([
                'success' => false,
                'message' => '{{ $config->modelNames->human }} not found'
            ],404);
            @endif
        }

        @if($config->options->localized)
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => __('messages.retrieved', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
        ]);
        @else
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => '{{ $config->modelNames->human }} retrieved successfully'
        ]);
        @endif
    }

    {!! $docUpdate !!}
    public function update($id, Update{{ $config->modelNames->name }}APIRequest $request): JsonResponse
    {
        /** @var {{ $config->modelNames->name }} ${{ $config->modelNames->camel }} */
        ${{ $config->modelNames->camel }} = {{ $config->modelNames->name }}::find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            @if($config->options->localized)
            return response()->json([
                'success' => false,
                'message' => __('messages.not_found', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
            ],404);
            @else
            return response()->json([
                'success' => false,
                'message' => '{{ $config->modelNames->human }} not found'
            ],404);
            @endif
        }

        ${{ $config->modelNames->camel }}->fill($request->all());
        ${{ $config->modelNames->camel }}->save();

        @if($config->options->localized)
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => __('messages.updated', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
        ]);
        @else
        return response()->json([
            'success' => true,
            'data' => ${{ $config->modelNames->camel }},
            'message' => '{{ $config->modelNames->name }} updated successfully'
        ]);
        @endif
    }

    {!! $docDestroy !!}
    public function destroy($id): JsonResponse
    {
        /** @var {{ $config->modelNames->name }} ${{ $config->modelNames->camel }} */
        ${{ $config->modelNames->camel }} = {{ $config->modelNames->name }}::find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            @if($config->options->localized)
            return response()->json([
                'success' => false,
                'message' => __('messages.not_found', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
            ],404);
            @else
            return response()->json([
                'success' => false,
                'message' => '{{ $config->modelNames->human }} not found'
            ],404);
            @endif
        }

        ${{ $config->modelNames->camel }}->delete();

        @if($config->options->localized)
        return response()->json([
            'success' => true,
            'data' => $id,
            'message' => __('messages.deleted', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')])
        ]);
        @else
        return response()->json([
            'success' => true,
            'data' => $id,
            'message' => '{{ $config->modelNames->human }} deleted successfully'
        ]);
        @endif
    }
}
