<?php declare(strict_types=1);

namespace Chiiya\Tmdb\Query;

class ExternalSource implements QueryParameterInterface
{
    final public const IMDB = 'imdb_id';

    final public const FREEBASE_MID = 'freebase_mid';

    final public const FREEBASE_ID = 'freebase_id';

    final public const TVDB = 'tvdb_id';

    final public const TVRAGE = 'tvrage_id';

    final public const FACEBOOK = 'facebook_id';

    final public const TWITTER = 'twitter_id';

    final public const INSTAGRAM = 'instagram_id';

    public function __construct(
        protected string $source = self::IMDB,
    ) {}

    public function getKey(): string
    {
        return 'external_source';
    }

    public function getValue(): string
    {
        return $this->source;
    }
}
