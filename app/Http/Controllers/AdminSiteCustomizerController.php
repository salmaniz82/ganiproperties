<?php
namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\PageCustomizerService;
use Illuminate\Http\Request;

class AdminSiteCustomizerController extends AdminPageCustomizerController
{
    public function handle(Request $request, string $component, PageCustomizerService $customizer, string $operation = 'edit')
    {
        abort_unless(in_array($component, ['header', 'footer'], true), 404);
        $page = new Page(['title' => ucfirst($component).' (global)', 'slug' => 'home', 'customizer_template' => 'page-customizer/templates/global-'.$component.'.json']);
        $base = url('/dashboard/site/'.$component);
        if ($operation === 'edit' && $request->isMethod('get')) {
            return view('admin.page-customizer', compact('page', 'component', 'base'));
        }
        if ($operation === 'schema' && $request->isMethod('get')) {
            $schemas = $customizer->sectionSchemas();
            $types = array_values($component === 'header' ? \App\Support\HeaderCustomizer::TYPES : \App\Support\FooterCustomizer::TYPES);
            $schemas['sections'] = array_values(array_filter($schemas['sections'], fn ($s) => in_array($s['id'], $types, true)));
            return response()->json($schemas);
        }
        if ($operation === 'preview' && $request->isMethod('get')) {
            $globalPreview = ['component' => $component, 'template' => $customizer->readDraftTemplate($page->customizer_template)];
            $page = new Page(['title' => 'Homepage', 'slug' => 'home', 'customizer_template' => 'page-customizer/templates/home.json']);
            return response()->view('store.customizer-page', compact('page', 'globalPreview'))->header('Cache-Control', 'private, no-store');
        }
        if ($operation === 'template' && $request->isMethod('post')) {
            $types = $component === 'header' ? \App\Support\HeaderCustomizer::TYPES : \App\Support\FooterCustomizer::TYPES;
            abort_unless($request->input('order') === array_keys($types) && array_keys($request->input('sections', [])) === array_keys($types), 422);
            foreach ($types as $id => $type) {
                abort_unless($request->input('sections.'.$id.'.type') === $type && ! $request->boolean('sections.'.$id.'.disabled'), 422);
                if (in_array($id, ['main-navigation', 'mobile-menu', 'right-cta', 'navigation', 'helpful-links', 'social-links', 'contact'], true)) {
                    $request->validate(['sections.'.$id.'.data.items' => ['present', 'array'], 'sections.'.$id.'.data.items.*.label' => ['required', 'string', 'max:1000'], 'sections.'.$id.'.data.items.*.url' => [$id === 'contact' ? 'nullable' : 'required', 'string', 'max:2048', 'regex:~^(?:/(?!/)|https?://|mailto:|tel:|\#)~i']]);
                }
            }
            return $this->save($request, $page, $customizer);
        }
        return match ($request->method().' '.$operation) {
            'GET template' => $this->template($page, $customizer),
            'GET revisions' => $this->revisions($page, $customizer),
            'POST publish' => $this->publish($page, $customizer),
            'POST restore' => $this->restore($request, $page, $customizer),
            'DELETE draft' => $this->discard($page, $customizer),
            'POST upload' => $this->upload($request, $page),
            default => abort(404),
        };
    }
}
