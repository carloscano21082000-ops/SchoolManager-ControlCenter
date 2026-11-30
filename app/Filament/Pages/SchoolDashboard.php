<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class SchoolDashboard extends Page
{
    protected static ?string $navigationLabel = 'Panel de control';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Panel de control';

    protected string $view = 'filament.pages.school-dashboard';
}