<?php

namespace App\Enums;

enum ProductTypeEnum: string
{
    case Battery = 'battery';
    case SolarPanel = 'solar_panel';
    case Connector = 'connector';
}
