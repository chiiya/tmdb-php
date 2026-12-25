<?php declare(strict_types=1);

namespace Chiiya\Tmdb\Tests\Unit;

use Chiiya\Tmdb\Entities\Common\CastCredit;
use Chiiya\Tmdb\Entities\People\MovieCastCredit;
use Chiiya\Tmdb\Entities\People\TvCastCredit;
use Chiiya\Tmdb\Entities\Television\Credits\CastRole;
use Chiiya\Tmdb\Tests\ApiTestCase;
use PHPUnit\Framework\Attributes\TestWith;

final class UnnamedCharacterTest extends ApiTestCase
{
    #[TestWith([CastCredit::class, 'seasons/credits'])]
    #[TestWith([MovieCastCredit::class, 'people/movie_credits'])]
    #[TestWith([TvCastCredit::class, 'people/tv_credits'])]
    public function test_accepts_credits_without_a_character(string $entity, string $response): void
    {
        $credit = json_decode($this->getMockResponse($response), true)['cast'][0];
        $this->assertNull($entity::decode([...$credit, 'character' => null])->character);
    }

    public function test_accepts_roles_without_a_character(): void
    {
        $role = CastRole::decode(['credit_id' => 'a', 'character' => null, 'episode_count' => 1]);
        $this->assertNull($role->character);
    }
}
