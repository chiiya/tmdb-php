<?php declare(strict_types=1);

namespace Chiiya\Tmdb\Query;

class AppendToResponse implements QueryParameterInterface
{
    final public const MOVIE_CREDITS = 'movie_credits';

    final public const TV_CREDITS = 'tv_credits';

    final public const CREDITS = 'credits';

    final public const COMBINED_CREDITS = 'combined_credits';

    final public const AGGREGATE_CREDITS = 'aggregate_credits';

    final public const EXTERNAL_IDS = 'external_ids';

    final public const TAGGED_IMAGES = 'tagged_images';

    final public const IMAGES = 'images';

    final public const TRANSLATIONS = 'translations';

    final public const ALTERNATIVE_NAMES = 'alternative_names';

    final public const ALTERNATIVE_TITLES = 'alternative_titles';

    final public const CHANGES = 'changes';

    final public const KEYWORDS = 'keywords';

    final public const RECOMMENDATIONS = 'recommendations';

    final public const RELEASE_DATES = 'release_dates';

    final public const REVIEWS = 'reviews';

    final public const SIMILAR = 'similar';

    final public const VIDEOS = 'videos';

    final public const WATCH_PROVIDERS = 'watch/providers';

    final public const CONTENT_RATINGS = 'content_ratings';

    final public const EPISODE_GROUPS = 'episode_groups';

    final public const SCREENED_THEATRICALLY = 'screened_theatrically';

    public function __construct(
        protected array $appends = [],
    ) {}

    public function getKey(): string
    {
        return 'append_to_response';
    }

    public function getValue(): string
    {
        return implode(',', $this->appends);
    }
}
