<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CheckControllerExists extends Command
{
    protected $signature = 'debug:check-controller';
    protected $description = 'Debug: Check if base Controller can be loaded';

    public function handle()
    {
        $controllerPath = app_path('Http/Controllers/Controller.php');

        $this->info("--- Debug Info ---");
        $this->line("Expected Controller Path: " . $controllerPath);
        $this->line("File Exists: " . (File::exists($controllerPath) ? 'Yes' : 'No'));

        if (File::exists($controllerPath)) {
            $this->line("File Content Snippet:");
            $lines = File::lines($controllerPath)->take(10); // Ambil 10 baris pertama
            foreach ($lines as $line) {
                $this->line("  " . $line);
            }
        }

        $this->info("\n--- Class Existence Check ---");
        $className = 'App\Http\Controllers\Controller';
        $this->line("Checking if class '$className' exists...");
        $this->line("class_exists result: " . (class_exists($className) ? 'TRUE' : 'FALSE'));

        $this->info("\n--- Attempting to Create Instance ---");
        try {
            $instance = new $className();
            $this->info("SUCCESS: Created instance of '$className'.");
            $this->line("Instance class: " . get_class($instance));
        } catch (\Throwable $e) {
            $this->error("FAILED: Could not create instance of '$className'.");
            $this->error("Error: " . $e->getMessage());
        }

        $this->info("\n--- Checking MovieController ---");
        $movieControllerClass = 'App\Http\Controllers\API\MovieController'; 
        $this->line("Checking if class '$movieControllerClass' can be loaded...");
        $this->line("class_exists result (without autoloading): " . (class_exists($movieControllerClass, false) ? 'TRUE' : 'FALSE'));
        $this->line("class_exists result (with autoloading): " . (class_exists($movieControllerClass, true) ? 'TRUE' : 'FALSE'));

         if (class_exists($movieControllerClass, true)) {
             $this->info("SUCCESS: '$movieControllerClass' class loaded.");
              try {
                  $instance = new $movieControllerClass();
                  $this->info("SUCCESS: Created instance of '$movieControllerClass'.");
                  $this->line("Base Controller class: " . get_parent_class($instance));
              } catch (\Throwable $e) {
                  $this->error("FAILED: Could not create instance of '$movieControllerClass'.");
                  $this->error("Error: " . $e->getMessage());
              }
         } else {
             $this->error("FAILED: '$movieControllerClass' class could not be loaded.");
         }
    }
}