<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadDemoProductImages extends Command
{
    protected $signature = 'demo:download-images
                            {--limit=1000 : Maximum number of images to download}';

    protected $description = 'Download filtered demo product images from the pazhanir dataset';

    public function handle(): int
    {
        $limit = min(1000, max(1, (int) $this->option('limit')));

        $csvUrl = 'https://raw.githubusercontent.com/pazhanir/product-images/main/product_datasets.csv';

        $this->info('Downloading product image dataset...');

        try {
            $response = Http::connectTimeout(20)
                ->timeout(180)
                ->retry(3, 2000, throw: false)
                ->get($csvUrl);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->error('Could not connect to GitHub.');
            return self::FAILURE;
        }

        if (! $response->successful()) {
            $this->error('Could not download the dataset CSV.');
            return self::FAILURE;
        }

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $response->body());
        rewind($stream);

        $header = fgetcsv($stream);

        if (! $header) {
            fclose($stream);
            $this->error('The CSV file is empty.');
            return self::FAILURE;
        }

        $urls = [];

        while (($row = fgetcsv($stream)) !== false) {
            foreach ($row as $value) {
                if (! is_string($value)) {
                    continue;
                }

                preg_match_all(
                    '~https://pazhanir\.github\.io/product-images/[^"\s,]+\.jpg~i',
                    $value,
                    $matches
                );

                foreach ($matches[0] as $url) {
                    $urls[$url] = true;
                }
            }
        }

        fclose($stream);

        // Exclude URLs whose names clearly suggest people or models.
        $blockedTerms = [
            'woman', 'women', 'girl', 'girls',
            'female', 'lady', 'ladies',
            'model', 'models', 'portrait',
            'fashion-model', 'human',
        ];

        $filteredUrls = [];

        foreach (array_keys($urls) as $url) {
            $name = strtolower(rawurldecode(
                basename(parse_url($url, PHP_URL_PATH) ?? '')
            ));

            $blocked = false;

            foreach ($blockedTerms as $term) {
                if (str_contains($name, $term)) {
                    $blocked = true;
                    break;
                }
            }

            if (! $blocked) {
                $filteredUrls[] = $url;
            }
        }

        $urls = array_slice($filteredUrls, 0, $limit);

        if (empty($urls)) {
            $this->error('No suitable image URLs were found.');
            return self::FAILURE;
        }

        $disk = Storage::disk('public');
        $disk->makeDirectory('products/demo');

        $downloaded = 0;
        $skipped = 0;
        $failed = 0;

        $this->info('Found ' . count($urls) . ' filtered image URLs.');
        $this->newLine();

        foreach ($urls as $index => $url) {
            $number = $index + 1;
            $path = sprintf('products/demo/%04d.jpg', $number);

            if ($disk->exists($path)) {
                $skipped++;
                $this->line("Skipped existing image: {$number}");
                continue;
            }

            try {
                $image = Http::connectTimeout(15)
                    ->timeout(60)
                    ->retry(2, 1000, throw: false)
                    ->get($url);

                if (! $image->successful()) {
                    $failed++;
                    $this->warn("Failed to download image: {$number}");
                    continue;
                }

                $contentType = strtolower(
                    $image->header('Content-Type', '')
                );

                if (! str_starts_with($contentType, 'image/')) {
                    $failed++;
                    $this->warn("Invalid image response: {$number}");
                    continue;
                }

                $body = $image->body();

                if (
                    strlen($body) > 10 * 1024 * 1024 ||
                    @getimagesizefromstring($body) === false
                ) {
                    $failed++;
                    $this->warn("Invalid or oversized image: {$number}");
                    continue;
                }

                $disk->put($path, $body);

                $downloaded++;
                $this->info("Downloaded {$number}/{$limit}");

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $failed++;
                $this->warn("Connection error for image: {$number}");
            }
        }

        $this->newLine();

        $this->table(
            ['Result', 'Count'],
            [
                ['New downloads', $downloaded],
                ['Already existed', $skipped],
                ['Failed', $failed],
                ['Total URLs processed', count($urls)],
            ]
        );

        $this->info('Images directory: storage/app/public/products/demo/');

        return self::SUCCESS;
    }
}
