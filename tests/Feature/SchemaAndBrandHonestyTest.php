<?php

namespace Tests\Feature;

use Database\Seeders\PillarArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaAndBrandHonestyTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_obey_honesty_constraints_title_length_and_valid_json_ld(): void
    {
        $this->seed(PillarArticleSeeder::class);

        $urls = [
            route('home'),
            route('services.index'),
            route('services.show', 'jasa-wc-mampet'),
            route('areas.city', 'bandar-lampung'),
            route('areas.city', 'metro'),
            route('areas.district', ['city' => 'metro', 'district' => 'metro-selatan']),
            route('documentations.index'),
            route('articles.index'),
            route('articles.show', 'cara-mengatasi-kitchen-sink-mampet-karena-lemak'),
            route('about.index'),
            route('contact.index'),
            route('legal.privacy'),
        ];

        $faqAllowedPaths = [
            parse_url(route('home'), PHP_URL_PATH) ?: '/',
            parse_url(route('services.show', 'jasa-wc-mampet'), PHP_URL_PATH) ?: '/',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertOk();

            $html = (string) $response->getContent();
            $path = parse_url($url, PHP_URL_PATH) ?: '/';

            // Zero em-dash in copy
            $this->assertStringNotContainsString('—', $html, "Em-dash found on {$url}");

            // Zero fabricated Rp prices or legal entity claims (PT/CV)
            $this->assertDoesNotMatchRegularExpression('/\bRp\s*[0-9]/i', $html, "Price number found on {$url}");
            $this->assertDoesNotMatchRegularExpression('/\b(?:PT|CV)\.?\s+[A-Z]/', $html, "PT/CV claim found on {$url}");

            // Title <= 58 chars
            preg_match('/<title>(.*?)<\/title>/s', $html, $titleMatch);
            $this->assertNotEmpty($titleMatch[1] ?? '', "Missing title on {$url}");
            $decodedTitle = html_entity_decode(trim($titleMatch[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $this->assertLessThanOrEqual(58, mb_strlen($decodedTitle), "Title exceeds 58 chars on {$url}: {$decodedTitle}");

            // JSON-LD scripts valid and compliant
            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $schemaMatches);
            $this->assertNotEmpty($schemaMatches[1], "Missing JSON-LD on {$url}");

            $typesFound = [];
            foreach ($schemaMatches[1] as $rawJson) {
                $decoded = json_decode($rawJson, true);
                $this->assertIsArray($decoded, "Invalid JSON-LD on {$url}");
                $typesFound[] = $decoded['@type'] ?? '';
                $this->assertStringNotContainsString('"InStock"', $rawJson);
                $this->assertStringNotContainsString('"aggregateRating"', $rawJson);
                $this->assertNotSame('Product', $decoded['@type'] ?? null);
            }

            if (in_array('FAQPage', $typesFound, true)) {
                $this->assertContains($path, $faqAllowedPaths, "Unexpected FAQPage JSON-LD on {$url}");
            }
        }
    }
}
