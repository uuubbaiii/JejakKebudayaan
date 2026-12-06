<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $cultureSlug = $request->query('budaya');
        $categorySlug = $request->query('kategori');
        if (($cultureSlug !== null && !is_string($cultureSlug))
            || ($categorySlug !== null && !is_string($categorySlug))) {
            abort(404);
        }

        $galleryHeading = 'Galeri Nusantara';
        $galleryDescription = 'Foto dan catatan dari naskah, kesenian, adat istiadat, serta tradisi daerah.';
        $galleryUrl = route('gallery.index');

        if ($categorySlug !== null) {
            if ($cultureSlug === null) {
                abort(404);
            }

            $parentCulture = Culture::published()->where('slug', $cultureSlug)->firstOrFail();
            if (Str::slug($parentCulture->gallery_label) === $categorySlug && $parentCulture->entries()->exists()) {
                $selectedCulture = $parentCulture->load('entries');
                $categoryName = $parentCulture->gallery_label;
            } else {
                $selectedCulture = Culture::published()
                    ->where('parent_slug', $parentCulture->slug)
                    ->where('slug', $categorySlug)
                    ->with('entries')
                    ->firstOrFail();
                $categoryName = $selectedCulture->name;
            }

            $cultures = collect([$selectedCulture]);
            $galleryHeading = 'Galeri ' . $categoryName . ' — ' . $parentCulture->name;
            $galleryDescription = 'Dokumentasi ' . $categoryName . ' dari ' . $parentCulture->name . '.';
            $galleryUrl = route('gallery.index', [
                'budaya' => $parentCulture->slug,
                'kategori' => $categorySlug,
            ]);
        } elseif ($cultureSlug !== null) {
            $selectedCulture = Culture::published()->where('slug', $cultureSlug)->firstOrFail();
            if ($selectedCulture->parent_slug) {
                $cultures = collect([$selectedCulture->load('entries')]);
                $galleryHeading = 'Galeri ' . $selectedCulture->name;
                $galleryDescription = 'Dokumentasi ' . $selectedCulture->name . ' dari ' . $selectedCulture->province . '.';
                $galleryUrl = route('gallery.index', [
                    'budaya' => $selectedCulture->parent_slug,
                    'kategori' => $selectedCulture->slug,
                ]);
            } else {
                $cultures = Culture::published()
                    ->where(function ($query) use ($selectedCulture) {
                        $query->where('slug', $selectedCulture->slug)
                            ->orWhere('parent_slug', $selectedCulture->slug);
                    })
                    ->with(['entries', 'children' => fn ($query) => $query->published()])
                    ->orderBy('sort_order')->orderBy('name')
                    ->get();
                $galleryHeading = 'Galeri ' . $selectedCulture->name;
                $galleryDescription = 'Seluruh dokumentasi budaya dari ' . $selectedCulture->name . '.';
                $galleryUrl = route('gallery.index', ['budaya' => $selectedCulture->slug]);
            }
        } else {
            $cultures = Culture::published()
                ->with(['entries', 'children' => fn ($query) => $query->published()])
                ->orderBy('sort_order')->orderBy('name')
                ->get();
        }

        $items = [];

        foreach ($cultures as $culture) {
            if ($culture->parent_slug) {
                $pageUrl = route('culture.category', [
                    'slug' => $culture->parent_slug,
                    'category' => $culture->slug,
                ]);
            } elseif ($culture->children->isNotEmpty() && $culture->entries->isNotEmpty()) {
                $pageUrl = route('culture.category', [
                    'slug' => $culture->slug,
                    'category' => Str::slug($culture->gallery_label),
                ]);
            } else {
                $pageUrl = route('culture.show', $culture->slug);
            }

            foreach ($culture->entries as $entry) {
                $items[] = [
                    'culture' => $culture,
                    'entry' => $entry,
                    'url' => $pageUrl . '#entry-' . $entry->id,
                ];
            }
        }

        $navigationCultures = Culture::published()
            ->whereNull('parent_slug')
            ->orderBy('sort_order')->orderBy('name')
            ->get();

        return view('gallery.index', compact(
            'items',
            'navigationCultures',
            'galleryHeading',
            'galleryDescription',
            'galleryUrl'
        ));
    }
}
