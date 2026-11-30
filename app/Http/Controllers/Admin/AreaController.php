<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Category;
use App\Models\Group;
use App\Models\Page;
use App\Models\Part;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\ComponentRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AreaController extends Controller
{
    //
    public function index()
    {
        $areas = Area::orderByDesc('sort')->orderBy('name')->get();
        return view('admin.areas.area-list', compact('areas'));
    }

    public function design(Area $area)
    {

        $valids = ComponentRegistry::forSegments($area->segment ?? []);

        return response()->view('admin.areas.area-design', compact('area', 'valids'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function designModel(Area $area, $model, $id)
    {

        switch ($model) {
            case 'Group':
                $m = Group::whereId($id)->first();
                break;
            case 'Category':
                $m = Category::whereId($id)->first();
                break;
            case 'Post':
                $m = Post::whereId($id)->first();
                break;
            case 'Page':
                $m = Page::whereId($id)->first();
                break;
            case 'Product':
                $m = Product::whereId($id)->first();
                break;
            default:
                return abort(404);
        }
        if ($m == null){
            return abort(404);
        }
        $valids = ComponentRegistry::forSegments($area->segment ?? []);

        $parts = $area->parts()->orderBy('sort')->get();
        foreach ($parts as $part) {
            $part->id = null;
        }
        if ($m->theme == null) {
            $data = ['parts' => $parts, 'use_default' => $area->use_default,'max' => 10];
        } else {
            $data = json_decode($m->theme, true);
        }
        return view('admin.areas.model-design', compact('m', 'valids', 'data', 'model'));
    }

    /**
     * screenshot segment
     * @param $segment
     * @param $part
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function image($segment, $part)
    {
        if (!ComponentRegistry::exists($segment, $part)) {
            abort(404);
        }
        $path = ComponentRegistry::root() . '/' . $segment . '/' . $part . '/screenshot.webp';
        if (!is_file($path)) {
            abort(404);
        }
        return response()->file($path, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function update(Request $request, Area $area)
    {
        $items = $this->validatedParts($request, $area->segment ?? []);
        $removed = $this->removedIds($request);

        $kept = $area->parts()->whereNotIn('id', $removed)->pluck('id')->all();
        $incomingExisting = collect($items)->pluck('id')->filter()->all();
        $total = count(array_unique(array_merge($kept, $incomingExisting))) + collect($items)->whereNull('id')->count();
        if ((int)$area->max > 0 && $total > (int)$area->max) {
            return redirect()->back()->withErrors([
                'parts' => __('This area accepts at most :MAX parts', ['MAX' => $area->max]),
            ]);
        }

        DB::transaction(function () use ($items, $removed, $area, $request) {
            foreach ($removed as $id) {
                $area->parts()->whereKey($id)->first()?->delete();
            }

            foreach ($items as $i => $item) {
                $part = $item['id'] ? $area->parts()->whereKey($item['id'])->first() : null;
                if ($part === null) {
                    $part = new Part();
                    $part->area_id = $area->id;
                }
                $part->segment = $item['segment'];
                $part->part = $item['part'];
                $part->sort = $i;
                $part->save();
            }

            $area->use_default = $request->has('use_default') ? 1 : 0;
            $area->save();
        });

        \Artisan::call('client');

        logAdmin(__METHOD__, __CLASS__, $area->id);

        return redirect()->back()->with(['message' => __('area :NAME of website updated', ['NAME' => $area->name])]);
    }

    public function updateModel(Request $request, $model, $id)
    {

//        return $request->all();
        switch ($model) {
            case 'Group':
                $m = Group::whereId($id)->first();
                break;
            case 'Category':
                $m = Category::whereId($id)->first();
                break;
            case 'Post':
                $m = Post::whereId($id)->first();
                break;
            case 'Page':
                $m = Page::whereId($id)->first();
                break;
            case 'Product':
                $m = Product::whereId($id)->first();
                break;
            default:
                return abort(404);
        }


        if ($m == null) {
            return abort(404);
        }

        $custom = $model . $m->id;
        $area = Area::where('name', strtolower($model))->first();
        $items = $this->validatedParts($request, $area?->segment);
        $removed = $this->removedIds($request);

        DB::transaction(function () use ($items, $removed, $custom, $m, $request) {
            foreach ($removed as $id) {
                Part::where('custom', $custom)->whereKey($id)->first()?->delete();
            }

            foreach ($items as $i => $item) {
                $part = $item['id'] ? Part::where('custom', $custom)->whereKey($item['id'])->first() : null;
                if ($part === null) {
                    $part = new Part();
                    $part->area_id = null;
                    $part->custom = $custom;
                }
                $part->segment = $item['segment'];
                $part->part = $item['part'];
                $part->sort = $i;
                $part->save();
            }

            $m->theme = [
                'parts' => Part::where('custom', $custom)->orderBy('sort')->get(),
                'use_default' => ($request->has('use_default')),
                'max' => 10,
            ];
            $m->save();
        });

        \Artisan::call('client');

        logAdmin(__METHOD__, __CLASS__, $m->id);

        return redirect()->back()->with(['message' => __('area :NAME of website updated', ['NAME' => $model.$m->id ])]);

    }

    public function sort(Area $area)
    {
        return view('admin.areas.area-sort', compact('area'));
    }

    public function sortSave(Request $request)
    {
        $areaId = null;
        foreach ($request->input('items', []) as $key => $v) {
            $p = Part::whereId($v['id'] ?? null)->first();
            if ($p === null) {
                continue;
            }
            $p->sort = $key;
            $p->save();
            $areaId = $p->area_id;
        }
        logAdmin(__METHOD__, __CLASS__, $areaId);
        return ['OK' => true, 'message' => __("As you wished sort saved")];
    }

    public function build(){

        $exitCode = \Artisan::call('client');
        $exitCode = \Artisan::call('build');

        // Get the command output from cache
        $output = cache()->get('build_command_output', 'No output available');

//        return response()->json([
//            'success' => $exitCode === 0,
//            'exit_code' => $exitCode,
//            'output' => $output
//        ]);
        logAdmin(__METHOD__, __CLASS__, null);
        if ($exitCode == 0){
            \Log::info($output);
            return redirect()->back()->with(['message' => __('Assets build successfully')]);
        }else{
            \Log::error($output);
            return redirect()->back()->with(['message' => __('Assets build failed')]);
        }
    }

    public function guide(){
        $areas = Area::all();
        return view('admin.areas.area-guide', compact('areas'));
    }

    private function validatedParts(Request $request, ?array $segments): array
    {
        $items = [];
        $invalid = [];
        foreach ($request->input('parts', []) as $raw) {
            $data = json_decode($raw, true);
            if (!is_array($data)) {
                continue;
            }
            $segment = $data['segment'] ?? null;
            $part = $data['part'] ?? null;
            $allowed = $segments === null || in_array($segment, $segments, true);
            if (!$allowed || !ComponentRegistry::exists($segment, $part)) {
                $invalid[] = $segment . '/' . $part;
                continue;
            }
            $items[] = [
                'id' => isset($data['id']) && is_numeric($data['id']) ? (int)$data['id'] : null,
                'segment' => $segment,
                'part' => $part,
            ];
        }

        if ($invalid !== []) {
            throw ValidationException::withMessages([
                'parts' => __('Invalid parts: :PARTS', ['PARTS' => implode(', ', $invalid)]),
            ]);
        }

        return $items;
    }

    private function removedIds(Request $request): array
    {
        $removed = json_decode((string)$request->input('removed', '[]'), true);
        if (!is_array($removed)) {
            return [];
        }

        return array_values(array_unique(array_filter($removed, fn($id) => is_numeric($id))));
    }
}
