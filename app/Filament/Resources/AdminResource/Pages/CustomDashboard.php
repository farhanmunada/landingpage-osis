<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CustomDashboard extends Page
{
    protected static string $view = 'filament.resources.admin-resource.pages.custom-dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = null; // tampil di root sidebar
    protected static ?int $navigationSort = 1; // urutan di sidebar
}
