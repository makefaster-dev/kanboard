<?php

namespace Kanboard\Console;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Class AssetPrecompressCommand
 *
 * Generates max-compression .gz (and .br when the brotli binary is available)
 * siblings for the static asset bundles, so the web server can serve them
 * directly (nginx gzip_static / brotli_static) instead of re-compressing at a
 * low level on every request.
 *
 * @package Kanboard\Console
 */
class AssetPrecompressCommand extends BaseCommand
{
    const ASSET_GLOBS = [
        'assets/css/*.min.css',
        'assets/js/*.min.js',
        'assets/img/*.svg',
    ];

    protected function configure()
    {
        $this
            ->setName('asset:precompress')
            ->setDescription('Generate precompressed (.gz/.br) siblings for static asset bundles')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $hasBrotli = $this->hasBrotliBinary();

        foreach (self::ASSET_GLOBS as $glob) {
            foreach (glob($glob) ?: [] as $file) {
                $contents = file_get_contents($file);

                file_put_contents($file.'.gz', gzencode($contents, 9));
                touch($file.'.gz', filemtime($file));

                if ($hasBrotli) {
                    exec('brotli -f -q 11 -o '.escapeshellarg($file.'.br').' '.escapeshellarg($file));
                    touch($file.'.br', filemtime($file));
                }

                $output->writeln('<info>'.$file.'</info> compressed');
            }
        }

        if (! $hasBrotli) {
            $output->writeln('<comment>brotli binary not found: only .gz siblings were generated</comment>');
        }

        return 0;
    }

    private function hasBrotliBinary()
    {
        exec('command -v brotli 2>/dev/null', $out, $status);
        return $status === 0;
    }
}
