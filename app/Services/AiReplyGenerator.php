<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Review;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiReplyGenerator
{
    public function generateDraftReply(Review $review, ?string $tone = null): string
    {
        $apiKey = (string) config('services.openai.key');
        $baseUrl = (string) config('services.openai.base_url', 'https://api.openai.com/v1');
        $model = (string) config('services.openai.model', 'gpt-4o-mini');

        if ($apiKey === '') {
            throw new \RuntimeException('Missing OpenAI API key. Set OPENAI_API_KEY.');
        }

        $locationName = $review->location?->name;
        $platform = $review->platform;
        $authorName = $review->author_name;
        $rating = $review->rating;
        $content = $review->content;

        $toneLine = $tone ? "Tone: {$tone}." : 'Tone: professional, warm, concise.';

        $system = 'You write helpful, brand-safe public replies to customer reviews for local businesses.';

        $user = "Write a reply to this review. {$toneLine}\n\n".
            "Platform: {$platform}\n".
            ($locationName ? "Business/Location: {$locationName}\n" : '').
            ($authorName ? "Reviewer: {$authorName}\n" : '').
            ($rating !== null ? "Rating: {$rating}/5\n" : '').
            "Review: \n".
            ($content ?: '(No written content provided)');

        $response = Http::baseUrl($baseUrl)
            ->withToken($apiKey)
            ->timeout(30)
            ->acceptJson()
            ->post('/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $user],
                ],
                'temperature' => 0.4,
            ]);

        if (! $response->successful()) {
            $message = $response->json('error.message') ?? $response->body();
            throw new \RuntimeException('AI provider request failed: '.Str::limit((string) $message, 500));
        }

        $text = (string) ($response->json('choices.0.message.content') ?? '');

        $text = trim($text);

        if ($text === '') {
            throw new \RuntimeException('AI provider returned an empty reply.');
        }

        return $text;
    }
}
