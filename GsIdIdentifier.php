<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Bridge\GsId;

use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;
use GalacticShrine\GsId\GsId;
use GalacticShrine\GsId\GsIdCase;
use GalacticShrine\GsId\GsIdFormat;

final readonly class GsIdIdentifier implements IdentifierInterface
{
    public function __construct(private GsId $Value) {}

    public function GetType(): string { return 'gsid'; }

    public function ToStorageString(): string
    {
        return $this->Value->toString(GsIdFormat::N, GsIdCase::Lower);
    }

    public function ToGsId(): GsId { return $this->Value; }

    public function __toString(): string { return $this->ToStorageString(); }
}
