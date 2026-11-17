<?php declare(strict_types=1);
/*
 * This file is part of Ender\GsId
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace GalacticShrine\Ender\Bridge\GsId;

use GalacticShrine\Ender\Contracts\Identity\IdentifierFactoryInterface;
use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;
use GalacticShrine\GsId\GsId;

/** Adapter of galactic-shrine/gsid ^2.0; no copied GsId implementation. */
final class GsIdFactory implements IdentifierFactoryInterface {
    
    public function Generate(): IdentifierInterface {

        return new GsIdIdentifier(GsId::newGsId());
    }

    public function FromString(string $Value): IdentifierInterface {

        return new GsIdIdentifier(GsId::fromString($Value));
    }

    public function FromBytes(string $Value): IdentifierInterface {

        return new GsIdIdentifier(GsId::fromBytes($Value));
    }
}
