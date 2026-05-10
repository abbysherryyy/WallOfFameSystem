<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ReflectionClass;

class GenerateControllerDocumentation extends Command
{
    protected $signature = 'docs:controllers';
    protected $description = 'Generate controller documentation';

    public function handle()
    {
        $controllers = collect(File::allFiles(app_path('Http/Controllers')));

        $doc = "# Controllers\n\n";

        foreach ($controllers as $file) {
            $className = 'App\\Http\\Controllers\\'.str_replace(
                ['/', '.php'],
                ['\\', ''],
                $file->getRelativePathname()
            );

            if (class_exists($className)) {
                $reflection = new ReflectionClass($className);
                $doc .= "## ".$reflection->getShortName()."\n";
                $doc .= "*Location:* app/Http/Controllers/{$file->getRelativePathname()}\n\n";

                $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
                if (!empty($methods)) {
                    $doc .= "### Methods\n";
                    foreach ($methods as $method) {
                        if ($method->class === $className) {
                            $doc .= "- {$method->name}()\n";
                        }
                    }
                    $doc .= "\n";
                }
            }
        }

        File::put(base_path('docs/controllers.md'), $doc);
        $this->info('Controller documentation generated at docs/controllers.md');
    }
}
