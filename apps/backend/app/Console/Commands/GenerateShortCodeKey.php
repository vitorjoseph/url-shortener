<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('short-code:key')]
#[Description('Create the secret key used to scramble the short codes')]
class GenerateShortCodeKey extends Command
{
    public function handle(): int
    {
        $path = $this->laravel->environmentFilePath();

        if (! is_file($path)) {
            $this->components->error('The .env file does not exist. Copy it from .env.example first.');

            return self::FAILURE;
        }

        $env = file_get_contents($path);

        if (preg_match('/^SHORT_CODE_KEY=[^\r\n]+/m', $env)) {
            $this->components->error('SHORT_CODE_KEY already exists and was not changed.');

            return self::FAILURE;
        }

        $line = 'SHORT_CODE_KEY='.bin2hex(random_bytes(32));
        $env = preg_replace('/^SHORT_CODE_KEY=/m', $line, $env, 1, $replaced);

        if ($replaced === 0) {
            $env = rtrim($env).PHP_EOL.$line.PHP_EOL;
        }

        file_put_contents($path, $env);

        $this->components->info('SHORT_CODE_KEY created.');
        $this->components->warn('Back it up and never change it: with a different key, new short codes can collide with existing ones.');

        return self::SUCCESS;
    }
}
