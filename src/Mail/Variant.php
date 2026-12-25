<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Mail;

enum Variant: string
{
    case Neutral = 'neutral';
    case Info = 'info';
    case Success = 'success';
    case Warning = 'warning';
    case Danger = 'danger';
}
