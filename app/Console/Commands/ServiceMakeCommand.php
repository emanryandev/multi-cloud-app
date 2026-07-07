<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ServiceMakeCommand extends Command
{
    // The name and signature of the console command
    protected $signature = 'make:service {name : The name of the service class}';

    // The console command description
    protected $description = 'Create a new service class';

    public function handle()
    {
        $name = $this->argument('name');

        // Format names to handle nested directories like "Payment/StripeService"
        $className = basename(str_replace('\\', '/', $name));
        $subFolder = dirname(str_replace('\\', '/', $name));
        $namespace = 'App\\Services' . ($subFolder !== '.' ? '\\' . str_replace('/', '\\', $subFolder) : '');

        $directory = app_path('Services/' . ($subFolder !== '.' ? $subFolder : ''));

        // Create the directory if it doesn't exist
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filePath = $directory . '/' . $className . '.php';

        if (File::exists($filePath)) {
            $this->error("Service {$name} already exists!");
            return Command::FAILURE;
        }

        // Define the blueprint structure of your service class
        $template = "<?php\n\nnamespace {$namespace};\n\nclass {$className}\n{\n    public function __construct()\n    {\n        //\n    }\n}\n";

        File::put($filePath, $template);

        $this->info("Service {$name} created successfully.");
        return Command::SUCCESS;
    }
}
