<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use Illuminate\Support\Str;

/** Menampilkan halaman budaya berdasarkan slug pada URL. */
class CultureController extends Controller
{
    /** Menampilkan budaya terbit beserta entrinya; slug yang tidak dikenal menghasilkan 404. */
    public function show(string $slug)
    {
        $culture = Culture::published()
            ->where('slug', $slug)
            ->with(['entries', 'children' => fn ($query) => $query->published()->with('entries')])
            ->firstOrFail();

        if ($culture->children->isNotEmpty()) {
            $categories = collect();
            if ($culture->entries->isNotEmpty()) {
                $categories->push([
                    'slug' => Str::slug($culture->gallery_label),
                    'name' => $culture->gallery_label,
                    'tagline' => $culture->tagline,
                    'image' => $culture->entries->first()->image,
                ]);
            }
            foreach ($culture->children as $child) {
                $categories->push([
                    'slug' => $child->slug,
                    'name' => $child->name,
                    'tagline' => $child->tagline,
                    'image' => $child->card_image,
                ]);
            }

            $cultures = Culture::published()
                ->whereNull('parent_slug')
                ->orderBy('sort_order')->orderBy('name')
                ->get();

            return view('culture.province', compact('culture', 'categories', 'cultures'));
        }

        $parentCulture = $culture->parent_slug
            ? Culture::published()->where('slug', $culture->parent_slug)->firstOrFail()
            : null;

        return $this->showEntries(
            $culture,
            $parentCulture,
            $parentCulture ? $culture->slug : null
        );
    }

    /** Menampilkan kategori di bawah halaman provinsi, termasuk kategori utama yang menempel di provinsi. */
    public function showCategory(string $slug, string $category)
    {
        $parentCulture = Culture::published()->where('slug', $slug)->firstOrFail();

        if (Str::slug($parentCulture->gallery_label) === $category && $parentCulture->entries()->exists()) {
            $culture = $parentCulture->load('entries');
        } else {
            $culture = Culture::published()
                ->where('parent_slug', $parentCulture->slug)
                ->where('slug', $category)
                ->with('entries')
                ->firstOrFail();
        }

        return $this->showEntries($culture, $parentCulture, $category);
    }

    private function showEntries(
        Culture $culture,
        ?Culture $parentCulture = null,
        ?string $categorySlug = null
    )
    {
        $others = Culture::published()
            ->where('id', '!=', $culture->id)
            ->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'slug', 'name']);
        $galleryLabel = $parentCulture && Str::slug($parentCulture->gallery_label) === $categorySlug
            ? $parentCulture->gallery_label
            : $culture->name;
        $galleryParams = ['budaya' => $parentCulture?->slug ?? $culture->slug];
        if ($parentCulture) {
            $galleryParams['kategori'] = $categorySlug ?? $culture->slug;
        }
        $galleryUrl = route('gallery.index', $galleryParams);

        return view('culture.show', compact('culture', 'others', 'parentCulture', 'galleryUrl', 'galleryLabel'));
    }
}
