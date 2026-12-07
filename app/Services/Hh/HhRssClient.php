<?php

namespace App\Services\Hh;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HhRssClient
{
    /**
     * @return array<int, array{title: string, link: string, guid: string, pubDate: string, description: string}>
     */
    public function fetch(string $query): array
    {
        $url = config('services.hh_rss.url');
        parse_str(ltrim($query, '?'), $params);

        try {
            $response = Http::withHeaders([
                'User-Agent' => config('services.hh_rss.user_agent'),
                'Accept' => 'application/rss+xml, application/xml, text/xml',
            ])
                ->retry(2, 500)
                ->timeout(20)
                ->get($url, $params);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('HH RSS request failed: '.$exception->getMessage(), 0, $exception);
        }

        if (! $response->successful()) {
            throw new RuntimeException('HH RSS returned HTTP '.$response->status().' for '.$url.'?'.$query);
        }

        $xml = simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);

        if ($xml === false || ! isset($xml->channel->item)) {
            return [];
        }

        $items = [];

        foreach ($xml->channel->item as $item) {
            $items[] = [
                'title' => trim((string) $item->title),
                'link' => trim((string) $item->link),
                'guid' => trim((string) $item->guid),
                'pubDate' => trim((string) $item->pubDate),
                'description' => (string) $item->description,
            ];
        }

        return $items;
    }
}
