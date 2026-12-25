<?php declare(strict_types=1);

namespace Chiiya\Tmdb\Enumerators;

class ImageFormat
{
    final public const POSTER = 'poster';

    final public const BACKDROP = 'backdrop';

    final public const PROFILE = 'profile';

    final public const LOGO = 'logo';

    final public const STILL = 'still';

    public static function formats(): array
    {
        return [
            'posters' => self::POSTER,
            'backdrops' => self::BACKDROP,
            'profiles' => self::PROFILE,
            'logos' => self::LOGO,
            'stills' => self::STILL,
        ];
    }
}
