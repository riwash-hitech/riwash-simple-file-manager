<?php

namespace Riwash\SimpleFileManager;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Riwash\SimpleFileManager\Components\FileUploader;

class SimpleFileManagerServiceProvider extends ServiceProvider
{
      public function boot()
      {
            // Load views
            $this->loadViewsFrom(__DIR__ . '/resources/views', 'simple-file-manager');

            // Register Blade component using view path directly
            Blade::component(FileUploader::class, 'fileupload');
            // Routes
            $this->loadRoutesFrom(__DIR__ . '/routes.php');

            // Publish public assets
            $this->publishes([
                  __DIR__ . '/public' => public_path('vendor/simple-file-manager'),
            ], 'public');

            // Publish views
            $this->publishes([
                  __DIR__ . '/resources/views' => resource_path('views/vendor/simple-file-manager'),
            ], 'views');

            // Load migrations
            $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
      }


      public function register() {}
}
