<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Bridge\GsId;

use GalacticShrine\Ender\Contracts\Identity\IdentifierFactoryInterface;
use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;
use GalacticShrine\GsId\GsId;

/** Adapter of galactic-shrine/gsid ^2.0; no copied GsId implementation. */
final class GsIdFactory implements IdentifierFactoryInterface
{
    public function Generate(): IdentifierInterface
    {
        return new GsIdIdentifier(GsId::newGsId());
    }

    public function FromString(string $Value): IdentifierInterface
    {
        return new GsIdIdentifier(GsId::fromString($Value));
    }
}
