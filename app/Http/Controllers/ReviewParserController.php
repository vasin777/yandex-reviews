<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Cache;

class ReviewParserController extends Controller
{
    private function getBaseUrl()
    {
        $link = Link::getLink();

        if (!$link) {
            throw new \Exception('Ссылка на организацию не найдена в базе данных');
        }

        return $link;
    }

    private function Client()
    {
        $client = new Client([
            'timeout' => 30,
            'verify' => false,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
            ]
        ]);

        return $client;
    }


    public function getOverallRating()
    {
        $baseUrl = $this->getBaseUrl();

        try {
            $client = $this->Client();

            $response = $client->get($baseUrl);
            $html = $response->getBody()->getContents();

            $crawler = new Crawler($html);

            $totalReviews = 0;
            $totalElement = $crawler->filter('h2.card-section-header__title');
            if ($totalElement->count() > 0) {
                $totalText = $totalElement->first()->text();
                if (preg_match('/(\d+)/', $totalText, $matches)) {
                    $totalReviews = (int) $matches[1];
                }
            }

            $orgRating = 0;
            $ratingElement = $crawler->filter('span.business-summary-rating-badge-view__rating-text');
            if ($ratingElement->count() > 0) {
                $ratingText = '';
                $ratingElement->each(function (Crawler $node) use (&$ratingText) {
                    $ratingText .= $node->text();
                });
                $orgRating = (float) str_replace(',', '.', $ratingText);
            }

            return response()->json([
                'success' => true,
                'overall_rating' => [
                    'rating' => $orgRating,
                    'total_reviews' => $totalReviews,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function getFeedback(Request $request)
    {
        $baseUrl = $this->getBaseUrl();
        $page = $request->get('page', 1);
        $url = $baseUrl . '?page=' . $page;

        try {
            $client = $this->Client();

            $response = $client->get($url);
            $html = $response->getBody()->getContents();

            $crawler = new Crawler($html);

            $reviewBlocks = $crawler->filter('div.business-reviews-card-view__review');

            $reviews = [];

            $reviewBlocks->each(function (Crawler $node, $index) use (&$reviews) {
                $author = '';
                $authorNode = $node->filter('div.business-review-view__author-name span[itemprop="name"]');
                if ($authorNode->count() > 0) {
                    $author = trim($authorNode->first()->text());
                }

                $authorUrl = '';
                $authorLink = $node->filter('div.business-review-view__author-name a');
                if ($authorLink->count() > 0) {
                    $authorUrl = $authorLink->first()->attr('href');
                }

                $level = '';
                $levelNode = $node->filter('div.business-review-view__author-caption');
                if ($levelNode->count() > 0) {
                    $level = trim($levelNode->first()->text());
                }

                $date = '';
                $dateNode = $node->filter('span.business-review-view__date span');
                if ($dateNode->count() > 0) {
                    $date = trim($dateNode->first()->text());
                }

                $dateRaw = '';
                $metaDate = $node->filter('meta[itemprop="datePublished"]');
                if ($metaDate->count() > 0) {
                    $dateRaw = $metaDate->first()->attr('content');
                }

                $ratingHtml = '';
                $starsNode = $node->filter('div.business-rating-badge-view__stars');
                if ($starsNode->count() > 0) {
                    $starsHtml = '';
                    $starSpans = $starsNode->filter('span.icon');
                    $starSpans->each(function (Crawler $span) use (&$starsHtml) {
                        $starsHtml .= $span->outerHtml();
                    });
                    $ratingHtml = $starsHtml;
                }

                $rating = 0;
                $ratingValue = $node->filter('meta[itemprop="ratingValue"]');
                if ($ratingValue->count() > 0) {
                    $rating = (float) $ratingValue->first()->attr('content');
                }

                $ratingLabel = '';
                $labelNode = $node->filter('div.business-rating-badge-view__stars');
                if ($labelNode->count() > 0) {
                    $ratingLabel = $labelNode->first()->attr('aria-label') ?? '';
                }

                $text = '';
                $textNode = $node->filter('div.business-review-view__body div.spoiler-view__text span');
                if ($textNode->count() > 0) {
                    $text = trim($textNode->first()->text());
                } else {
                    $textNode = $node->filter('div[itemprop="reviewBody"]');
                    if ($textNode->count() > 0) {
                        $text = trim($textNode->first()->text());
                    }
                }

                $textFull = '';
                $textFullNode = $node->filter('div.business-review-view__body div.spoiler-view__text');
                if ($textFullNode->count() > 0) {
                    $textFull = trim($textFullNode->first()->text());
                }

                $hasMoreButton = $node->filter('span.business-review-view__expand')->count() > 0;

                $likes = 0;
                $dislikes = 0;

                $reactionNodes = $node->filter('div.business-reactions-view__container');
                $reactionNodes->each(function (Crawler $reactionNode) use (&$likes, &$dislikes) {
                    $countNode = $reactionNode->filter('div.business-reactions-view__counter');
                    if ($countNode->count() > 0) {
                        $count = (int) $countNode->first()->text();

                        if ($reactionNode->filter('span._dislike')->count() > 0) {
                            $dislikes = $count;
                        } else {
                            $likes = $count;
                        }
                    }
                });

                $hasResponse = $node->filter('div.business-review-view__comment-expand')->count() > 0;

                if (!empty($author) || !empty($text)) {
                    $reviews[] = [
                        'index' => $index + 1,
                        'author' => $author,
                        'author_url' => $authorUrl ? $authorUrl : null,
                        'level' => $level,
                        'date' => $date,
                        'date_raw' => $dateRaw,
                        'rating' => $rating,
                        'rating_html' => $ratingHtml,
                        'rating_label' => $ratingLabel,
                        'text' => $text,
                        'text_full' => $textFull,
                        'has_more' => $hasMoreButton,
                        'likes' => $likes,
                        'dislikes' => $dislikes,
                        'has_response' => $hasResponse,
                    ];
                }
            });

            $totalReviews = 0;
            $orgRatingHtml = '';

            if ($page == 1) {
                $totalElement = $crawler->filter('h2.card-section-header__title');
                if ($totalElement->count() > 0) {
                    $totalText = $totalElement->first()->text();
                    if (preg_match('/(\d+)/', $totalText, $matches)) {
                        $totalReviews = (int) $matches[1];
                    }
                }

                $ratingElement = $crawler->filter('span.business-summary-rating-badge-view__rating-text');
                if ($ratingElement->count() > 0) {
                    $ratingText = '';
                    $ratingElement->each(function (Crawler $node) use (&$ratingText) {
                        $ratingText .= $node->text();
                    });
                }

                $orgStarsNode = $crawler->filter('div.business-summary-rating-badge-view__stars-and-count div.business-rating-badge-view__stars');
                if ($orgStarsNode->count() > 0) {
                    $starSpans = $orgStarsNode->filter('span.icon');
                    $orgRatingHtml = '';
                    $starSpans->each(function (Crawler $span) use (&$orgRatingHtml) {
                        $orgRatingHtml .= $span->outerHtml();
                    });
                }
            }

            $paginationLinks = $crawler->filter('ol.seo-pagination-view a');
            $totalPages = 0;
            $nextPage = null;
            $prevPage = null;

            if ($paginationLinks->count() > 0) {
                $paginationLinks->each(function (Crawler $link) use (&$totalPages) {
                    $text = $link->text();
                    if (is_numeric($text)) {
                        $totalPages = max($totalPages, (int) $text);
                    }
                });

                if ($page < $totalPages) {
                    $nextPage = $page + 1;
                }

                if ($page > 1) {
                    $prevPage = $page - 1;
                }
            }

            return response()->json([
                'success' => true,
                'pagination' => [
                    'current_page' => $page,
                    'next_page' => $nextPage,
                    'prev_page' => $prevPage,
                    'total_pages' => $totalPages,
                    'total_reviews' => $totalReviews,
                ],
                'total_reviews_on_page' => count($reviews),
                'reviews' => $reviews,
                'link_to_map' => $baseUrl,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function getAllFeedback(Request $request)
    {
        $baseUrl = $this->getBaseUrl();
        $currentPage = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);
        $forceRefresh = $request->get('refresh', false);
        $maxEmptyPages = 3;

        $sortBy = $request->get('sort_by');
        $sortOrder = $request->get('sort_order', 'desc');

        $cacheKey = 'all_reviews_' . md5($baseUrl);
        $cacheTime = 3600;

        try {
            set_time_limit(300);
            $cachedData = Cache::get($cacheKey);

            if ($forceRefresh || !$cachedData) {
                $allReviews = [];
                $totalReviewsOnSite = 0;
                $page = 1;
                $hasMorePages = true;
                $collectedPages = 0;
                $emptyPagesCount = 0;
                $consecutiveEmptyPages = 0;
                $lastPageWithData = 1;
                $pageOrder = [];

                $firstPageResponse = $this->getFeedback(new Request(['page' => 1]));
                $firstPageData = $firstPageResponse->getData();

                if (!$firstPageData->success) {
                    throw new \Exception('Не удалось получить первую страницу отзывов');
                }

                $totalReviewsOnSite = $firstPageData->pagination->total_reviews ?? 0;
                $totalPages = $firstPageData->pagination->total_pages ?? 1;

                if (!empty($firstPageData->reviews)) {
                    $reviewsCount = count($firstPageData->reviews);
                    foreach ($firstPageData->reviews as $index => $review) {
                        $reviewArray = (array) $review;
                        $reviewArray['_meta'] = [
                            'page' => 1,
                            'position' => $index,
                            'original_index' => count($allReviews)
                        ];
                        $allReviews[] = $reviewArray;
                    }
                    $collectedPages++;
                    $lastPageWithData = 1;
                    $pageOrder[1] = count($allReviews) - $reviewsCount;
                } else {
                    $emptyPagesCount++;
                }

                $page = 2;
                while ($hasMorePages) {
                    if ($page > 200) {
                        break;
                    }

                    try {
                        $response = $this->getFeedback(new Request(['page' => $page]));
                        $data = $response->getData();

                        if (!$data->success) {
                            throw new \Exception("Ошибка при получении страницы {$page}");
                        }

                        $reviewsCount = empty($data->reviews) ? 0 : count($data->reviews);

                        if (empty($data->reviews) || $reviewsCount === 0) {
                            $emptyPagesCount++;
                            $consecutiveEmptyPages++;

                            if ($consecutiveEmptyPages >= $maxEmptyPages) {
                                \Log::info("Достигнуто максимальное количество пустых страниц подряд ({$maxEmptyPages}). Останавливаем сбор на странице {$page}.");
                                $hasMorePages = false;
                                break;
                            }

                            $page++;
                            continue;
                        }

                        $consecutiveEmptyPages = 0;
                        $lastPageWithData = $page;
                        $pageOrder[$page] = count($allReviews);

                        foreach ($data->reviews as $index => $review) {
                            $reviewArray = (array) $review;
                            $reviewArray['_meta'] = [
                                'page' => $page,
                                'position' => $index,
                                'original_index' => count($allReviews)
                            ];
                            $allReviews[] = $reviewArray;
                        }
                        $collectedPages++;

                        if (!$data->pagination->next_page) {
                            $hasMorePages = false;
                            break;
                        }

                        if ($reviewsCount < 30 && $reviewsCount > 0) {
                            $nextPage = $page + 1;
                            try {
                                $checkResponse = $this->getFeedback(new Request(['page' => $nextPage]));
                                $checkData = $checkResponse->getData();

                                if (empty($checkData->reviews)) {
                                    \Log::info("На следующей странице {$nextPage} нет отзывов. Это последняя страница с данными.");
                                    $hasMorePages = false;
                                    break;
                                }
                            } catch (\Exception $e) {
                                \Log::info("Не удалось проверить следующую страницу, предполагаем что это конец.");
                                $hasMorePages = false;
                                break;
                            }
                        }

                        $page++;
                        usleep(300000);

                    } catch (\Exception $e) {
                        $emptyPagesCount++;
                        $consecutiveEmptyPages++;

                        if ($consecutiveEmptyPages >= $maxEmptyPages) {
                            $hasMorePages = false;
                            break;
                        }

                        $page++;
                    }
                }

                $cachedData = [
                    'reviews' => $allReviews,
                    'reviews_original' => $allReviews,
                    'total_reviews' => count($allReviews),
                    'total_reviews_on_site' => $totalReviewsOnSite,
                    'collected_at' => now()->toDateTimeString(),
                    'pages_parsed' => $collectedPages,
                    'last_page_with_data' => $lastPageWithData,
                    'total_pages_on_site' => $totalPages,
                    'empty_pages_found' => $emptyPagesCount,
                    'collection_completed' => !$hasMorePages,
                    'page_order' => $pageOrder,
                ];

                Cache::put($cacheKey, $cachedData, $cacheTime);
            }

            $cachedData = $this->ensureCacheKeys($cachedData);

            $reviewsToOutput = $cachedData['reviews'];

            if ($sortBy !== null) {
                usort($reviewsToOutput, function ($a, $b) use ($sortBy, $sortOrder) {
                    $comparison = 0;

                    switch ($sortBy) {
                        case 'rating':
                            $valA = $a['rating'] ?? 0;
                            $valB = $b['rating'] ?? 0;
                            $comparison = $valA <=> $valB;
                            break;

                        case 'likes':
                            $valA = $a['likes'] ?? 0;
                            $valB = $b['likes'] ?? 0;
                            $comparison = $valA <=> $valB;
                            break;

                        case 'date':
                            $dateA = strtotime($a['date_raw'] ?? $a['date']);
                            $dateB = strtotime($b['date_raw'] ?? $b['date']);
                            $comparison = $dateA <=> $dateB;
                            break;
                    }

                    return ($sortOrder === 'desc') ? -$comparison : $comparison;
                });
            } else {
                $reviewsToOutput = array_map(function ($review) {
                    unset($review['_meta']);
                    return $review;
                }, $cachedData['reviews_original'] ?? $cachedData['reviews']);
            }

            $totalCollected = count($reviewsToOutput);

            $offset = ($currentPage - 1) * $perPage;
            $paginatedReviews = array_slice($reviewsToOutput, $offset, $perPage);
            $totalPages = ceil($totalCollected / $perPage);

            $nextPage = $currentPage < $totalPages ? $currentPage + 1 : null;
            $prevPage = $currentPage > 1 ? $currentPage - 1 : null;

            $response = [
                'success' => true,
                'cached' => !$forceRefresh && Cache::has($cacheKey),
                'cached_at' => $cachedData['collected_at'],
                'pagination' => [
                    'current_page' => $currentPage,
                    'per_page' => $perPage,
                    'next_page' => $nextPage,
                    'prev_page' => $prevPage,
                    'total_pages' => $totalPages,
                    'total_reviews' => $totalCollected,
                    'total_reviews_on_site' => $cachedData['total_reviews_on_site'],
                ],
                'reviews' => $paginatedReviews,
                'link_to_map' => $baseUrl,
            ];

            if ($sortBy !== null) {
                $response['sorting'] = [
                    'by' => $sortBy,
                    'order' => $sortOrder,
                    'applied' => true
                ];
            } else {
                $response['sorting'] = [
                    'applied' => false,
                    'description' => 'Отзывы в исходном порядке (как на Яндекс Картах)'
                ];
            }

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    private function ensureCacheKeys($cachedData)
    {
        $defaultData = [
            'reviews' => [],
            'reviews_original' => [],
            'total_reviews' => 0,
            'total_reviews_on_site' => 0,
            'collected_at' => null,
            'pages_parsed' => 0,
            'last_page_with_data' => null,
            'total_pages_on_site' => 0,
            'empty_pages_found' => 0,
            'collection_completed' => true,
            'page_order' => [],
        ];

        if (!is_array($cachedData)) {
            return $defaultData;
        }

        foreach ($defaultData as $key => $value) {
            if (!isset($cachedData[$key])) {
                $cachedData[$key] = $value;
            }
        }

        if (empty($cachedData['reviews_original']) && !empty($cachedData['reviews'])) {
            $cachedData['reviews_original'] = $cachedData['reviews'];
        }

        return $cachedData;
    }


    public function clearReviewsCache()
    {
        $baseUrl = $this->getBaseUrl();
        $cacheKey = 'all_reviews_' . md5($baseUrl);

        Cache::forget($cacheKey);

        return response()->json([
            'success' => true,
            'message' => 'Кэш отзывов успешно очищен'
        ]);
    }
}