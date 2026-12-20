<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndSitemapIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_respects_indexing_flag_and_sends_no_cookies(): void
    {
        config(['siger.indexing_enabled' => false]);
        $locked = $this->get('/robots.txt');
        $locked->assertOk();
        $locked->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertSame([], $locked->headers->getCookies());
        $locked->assertSee("User-agent: *\nDisallow: /", false);

        config(['siger.indexing_enabled' => true]);
        $open = $this->get('/robots.txt');
        $open->assertOk();
        $this->assertSame([], $open->headers->getCookies());
        $open->assertSee('Allow: /', false);
        $open->assertSee('Disallow: /admin', false);
        $open->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_sitemap_xml_contains_indexable_urls_only_and_sends_no_cookies(): void
    {
        $publishedArticle = Article::factory()->published()->create(['slug' => 'panduan-pipa-aman']);
        $draftArticle = Article::factory()->create(['slug' => 'draf-rahasia-artikel']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertSame([], $response->headers->getCookies());

        $xml = $response->getContent();
        $this->assertNotFalse(simplexml_load_string((string) $xml));

        $response->assertSee(route('home'), false);
        $response->assertSee(route('services.index'), false);
        $response->assertSee(route('services.show', 'jasa-wc-mampet'), false);
        $response->assertSee(route('areas.city', 'bandar-lampung'), false);
        $response->assertSee(route('areas.city', 'metro'), false);
        $response->assertSee(route('areas.district', ['city' => 'metro', 'district' => 'metro-selatan']), false);
        $response->assertSee(route('articles.show', $publishedArticle->slug), false);

        $response->assertDontSee(route('legal.privacy'), false);
        $response->assertDontSee(route('login'), false);
        $response->assertDontSee('/admin', false);
        $response->assertDontSee($draftArticle->slug, false);
        $response->assertSee('bumi-waras', false);
        $response->assertDontSee('pesisir-utara', false);
    }

    public function test_non_indexable_districts_stay_accessible_with_noindex_and_unknown_slugs_return_404(): void
    {
        config(['siger.indexing_enabled' => true]);

        $nonIndexable = $this->get('/area/pesisir-barat/pesisir-utara');
        $nonIndexable->assertOk();
        $nonIndexable->assertSee('<meta name="robots" content="noindex, follow">', false);

        $zonaOneAll = $this->get('/area/bandar-lampung/bumi-waras');
        $zonaOneAll->assertOk();
        $zonaOneAll->assertSee('<meta name="robots" content="index, follow">', false);

        $indexable = $this->get('/area/bandar-lampung/kedaton');
        $indexable->assertOk();
        $indexable->assertSee('<meta name="robots" content="index, follow">', false);

        $this->get('/layanan/layanan-tidak-ada')->assertNotFound();
        $this->get('/area/kota-tidak-ada')->assertNotFound();
        $this->get('/area/metro/kecamatan-tidak-ada')->assertNotFound();
        $this->get('/artikel/artikel-tidak-ada')->assertNotFound();
    }

    public function test_paginated_filtered_and_privacy_pages_emit_noindex_follow_when_indexing_enabled(): void
    {
        config(['siger.indexing_enabled' => true]);

        $privacy = $this->get(route('legal.privacy'));
        $privacy->assertOk();
        $privacy->assertSee('<meta name="robots" content="noindex, follow">', false);

        $filteredArticles = $this->get(route('articles.index', ['q' => 'lemak']));
        $filteredArticles->assertOk();
        $filteredArticles->assertSee('<meta name="robots" content="noindex, follow">', false);
        $filteredArticles->assertSee('<link rel="canonical" href="'.route('articles.index').'">', false);

        $pagedArticles = $this->get(route('articles.index', ['page' => 2]));
        $pagedArticles->assertOk();
        $pagedArticles->assertSee('<meta name="robots" content="noindex, follow">', false);
        $pagedArticles->assertSee('<link rel="canonical" href="'.route('articles.index').'">', false);
    }
}
